<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class OnePayService
{
    public function isMock(): bool
    {
        return (bool) config('onepay.mock', true);
    }

    public function createPaymentLink(Registration $registration): string
    {
        $txnRef = $registration->txn_ref ?: $this->makeTxnRef($registration);
        $registration->forceFill(['txn_ref' => $txnRef])->save();

        $amountVnd = $this->amountVnd((float) $registration->amount_usd);
        $vpcAmount = $this->vpcAmount($amountVnd);

        if ($this->isMock()) {
            return URL::temporarySignedRoute('payment.onepay.mock', now()->addHours(2), [
                'txnRef' => $txnRef,
            ]);
        }

        $channel = strtoupper((string) config('onepay.currency', 'VND')) === 'USD' ? 'usd' : 'vnd';
        $merchant = config("onepay.{$channel}");

        $params = [
            'vpc_Version' => '2',
            'vpc_Command' => 'pay',
            'vpc_AccessCode' => $merchant['access_code'],
            'vpc_Merchant' => $merchant['merchant_id'],
            'vpc_Locale' => $registration->form_language === 'vi' ? 'vn' : 'en',
            'vpc_ReturnURL' => url(config('onepay.return_url')),
            'vpc_MerchTxnRef' => $txnRef,
            'vpc_OrderInfo' => $registration->delegate_id,
            'vpc_Amount' => (string) $vpcAmount,
            'vpc_Currency' => strtoupper((string) config('onepay.currency', 'VND')),
            'vpc_TicketNo' => request()->ip() ?? '127.0.0.1',
        ];

        $params['vpc_SecureHash'] = $this->hash($params, $merchant['hash_code']);

        return rtrim($merchant['payment_url'], '?').'?'.http_build_query($params);
    }

    public function amountVnd(float $amount): int
    {
        $fee = (float) config('onepay.transaction_fee_rate', 0);

        // Conference registration amounts are stored in VND (legacy column: amount_usd).
        if (strtoupper((string) config('conference.fee_currency', 'VND')) === 'VND') {
            return (int) round($amount * (1 + $fee));
        }

        $rate = (float) config('onepay.vnd_per_usd', 25000);
        $base = $amount * $rate;

        return (int) round($base * (1 + $fee));
    }

    public function vpcAmount(int $amountVnd): int
    {
        return $amountVnd * 100;
    }

    /**
     * @param  array<string, string>  $params
     */
    public function hash(array $params, ?string $secret = null): string
    {
        $secret ??= (string) config('onepay.vnd.hash_code');

        ksort($params);
        $parts = [];
        foreach ($params as $key => $value) {
            if (str_starts_with($key, 'vpc_') && $key !== 'vpc_SecureHash' && $value !== '' && $value !== null) {
                $parts[] = $key.'='.$value;
            }
        }

        $key = ctype_xdigit($secret) && (strlen($secret) % 2 === 0)
            ? pack('H*', $secret)
            : $secret;

        return strtoupper(hash_hmac('sha256', implode('&', $parts), $key));
    }

    /**
     * @param  array<string, mixed>  $params
     */
    public function verifyHash(array $params, ?string $secret = null): bool
    {
        $received = strtoupper((string) ($params['vpc_SecureHash'] ?? ''));
        if ($received === '') {
            return false;
        }

        $check = $params;
        unset($check['vpc_SecureHash'], $check['vpc_SecureHashType']);

        $stringParams = [];
        foreach ($check as $key => $value) {
            $stringParams[(string) $key] = (string) $value;
        }

        return hash_equals($received, $this->hash($stringParams, $secret));
    }

    protected function makeTxnRef(Registration $registration): string
    {
        return 'VAGO26'.Str::upper(Str::random(8)).$registration->id;
    }
}
