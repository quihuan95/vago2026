<?php

namespace Tests\Unit;

use App\Models\Registration;
use App\Services\DelegateIdGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DelegateIdGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_generates_first_delegate_id(): void
    {
        $id = app(DelegateIdGenerator::class)->generate();

        $this->assertSame('VAGO26-DEL-0001', $id);
    }

    public function test_increments_sequence(): void
    {
        Registration::query()->create([
            'delegate_id' => 'VAGO26-DEL-0003',
            'category' => 'independent_delegate',
            'full_name' => 'Test',
            'email' => 'a@example.com',
            'country' => 'VN',
            'form_language' => 'vi',
            'payment_status' => 'paid',
            'amount_usd' => 0,
        ]);

        $id = app(DelegateIdGenerator::class)->generate();

        $this->assertSame('VAGO26-DEL-0004', $id);
    }
}
