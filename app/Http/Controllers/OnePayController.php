<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Registration;
use App\Services\OnePayService;
use App\Services\RegistrationPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OnePayController extends Controller
{
    public function mock(Request $request, string $txnRef)
    {
        abort_unless($request->hasValidSignature(), 403);

        $registration = Registration::query()->where('txn_ref', $txnRef)->firstOrFail();

        return view('payment.mock', compact('registration', 'txnRef'));
    }

    public function mockPay(Request $request, OnePayService $onePay, RegistrationPaymentService $payments)
    {
        $txnRef = (string) $request->input('txnRef');
        $result = (string) $request->input('result', 'success');

        $registration = Registration::query()->where('txn_ref', $txnRef)->firstOrFail();

        if ($result === 'success') {
            $cacheKey = 'onepay.paid.'.$txnRef;
            if (! Cache::has($cacheKey)) {
                Cache::put($cacheKey, true, now()->addDay());
                $payments->markAsPaid($registration, $txnRef);
            }

            return redirect()->route('payment.onepay.return', [
                'vpc_TxnResponseCode' => '0',
                'vpc_MerchTxnRef' => $txnRef,
                'vpc_OrderInfo' => $registration->delegate_id,
                'vpc_SecureHash' => 'MOCK',
            ]);
        }

        $registration->forceFill(['payment_status' => PaymentStatus::Failed])->save();

        return redirect()->route('payment.onepay.return', [
            'vpc_TxnResponseCode' => '1',
            'vpc_MerchTxnRef' => $txnRef,
            'vpc_OrderInfo' => $registration->delegate_id,
            'vpc_SecureHash' => 'MOCK',
        ]);
    }

    public function return(Request $request, OnePayService $onePay, RegistrationPaymentService $payments)
    {
        $txnRef = (string) $request->input('vpc_MerchTxnRef');
        $code = (string) $request->input('vpc_TxnResponseCode');

        $registration = Registration::query()->where('txn_ref', $txnRef)->first();

        if ($registration && $code === '0' && ! $onePay->isMock()) {
            if ($onePay->verifyHash($request->all())) {
                $cacheKey = 'onepay.paid.'.$txnRef;
                if (! Cache::has($cacheKey)) {
                    Cache::put($cacheKey, true, now()->addDay());
                    $payments->markAsPaid($registration, $txnRef);
                }
            }
        }

        $locale = session('locale', config('conference.default_locale', 'en'));

        return redirect("/{$locale}/register")->with(
            $code === '0' ? 'payment_success' : 'payment_failed',
            $code === '0'
                ? __('conference.payment.success')
                : __('conference.payment.failed')
        );
    }

    public function callback(Request $request, OnePayService $onePay, RegistrationPaymentService $payments)
    {
        $txnRef = (string) $request->input('vpc_MerchTxnRef');
        $code = (string) $request->input('vpc_TxnResponseCode');

        if ($code === '0' && ($onePay->isMock() || $onePay->verifyHash($request->all()))) {
            $registration = Registration::query()->where('txn_ref', $txnRef)->first();
            if ($registration) {
                $cacheKey = 'onepay.paid.'.$txnRef;
                if (! Cache::has($cacheKey)) {
                    Cache::put($cacheKey, true, now()->addDay());
                    $payments->markAsPaid($registration, $txnRef);
                }
            }

            return response('responsecode=1&desc=confirm-success');
        }

        return response('responsecode=0&desc=confirm-fail');
    }
}
