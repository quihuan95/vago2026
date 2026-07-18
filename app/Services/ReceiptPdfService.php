<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\Storage;

class ReceiptPdfService
{
    /**
     * Stub: write a simple text receipt placeholder.
     * Replace with Dompdf rendering when templates are ready.
     */
    public function generate(Registration $registration): ?string
    {
        $path = 'receipts/'.$registration->delegate_id.'.txt';
        $body = implode("\n", [
            'VAGO 2026 Payment Receipt',
            'Delegate ID: '.$registration->delegate_id,
            'Name: '.$registration->full_name,
            'Amount VND: '.$registration->amount_usd,
            'Paid at: '.optional($registration->paid_at)->toDateTimeString(),
            'Txn: '.$registration->txn_ref,
        ]);

        Storage::disk('public')->put($path, $body);

        return $path;
    }
}
