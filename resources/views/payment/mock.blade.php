<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('conference.payment.mock_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-neutral text-body font-sans flex items-center justify-center p-6">
    <div class="w-full max-w-md rounded-lg border border-border bg-page p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-secondary">{{ __('conference.payment.mock_title') }}</h1>
        <p class="mt-3 text-sm text-muted">{{ $registration->delegate_id }} — {{ $registration->full_name }}</p>
        <p class="mt-1 text-sm">VND {{ \App\Support\ConferenceFeeCalculator::formatAmount((float) $registration->amount_usd) }}</p>
        <p class="mt-1 text-xs text-muted">Txn: {{ $txnRef }}</p>

        <form method="post" action="{{ route('payment.onepay.mock.pay') }}" class="mt-8 space-y-3">
            @csrf
            <input type="hidden" name="txnRef" value="{{ $txnRef }}">
            <button name="result" value="success" class="btn-primary w-full">{{ __('conference.payment.mock_pay') }}</button>
            <button name="result" value="fail" class="btn-secondary w-full">{{ __('conference.payment.mock_fail') }}</button>
        </form>
    </div>
</body>
</html>
