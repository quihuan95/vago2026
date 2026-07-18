<?php

namespace Tests\Unit;

use App\Services\OnePayService;
use Tests\TestCase;

class OnePayServiceTest extends TestCase
{
    public function test_amount_vnd_uses_stored_vnd_and_fee(): void
    {
        config([
            'conference.fee_currency' => 'VND',
            'onepay.transaction_fee_rate' => 0.1,
        ]);

        $service = app(OnePayService::class);

        $this->assertSame(2_200_000, $service->amountVnd(2_000_000));
        $this->assertSame(220_000_000, $service->vpcAmount(2_200_000));
    }

    public function test_amount_vnd_converts_usd_when_configured(): void
    {
        config([
            'conference.fee_currency' => 'USD',
            'onepay.vnd_per_usd' => 25000,
            'onepay.transaction_fee_rate' => 0.1,
        ]);

        $service = app(OnePayService::class);

        $this->assertSame(2_750_000, $service->amountVnd(100));
    }

    public function test_hash_is_deterministic(): void
    {
        $service = app(OnePayService::class);
        $params = [
            'vpc_Amount' => '100000',
            'vpc_MerchTxnRef' => 'ABC',
            'vpc_Merchant' => 'TEST',
        ];

        $hash = $service->hash($params, 'aabbcc');

        $this->assertNotEmpty($hash);
        $this->assertSame($hash, $service->hash($params, 'aabbcc'));
        $this->assertTrue($service->verifyHash($params + ['vpc_SecureHash' => $hash], 'aabbcc'));
    }

    public function test_mock_mode_enabled_in_tests(): void
    {
        $this->assertTrue(app(OnePayService::class)->isMock());
    }
}
