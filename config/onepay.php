<?php

return [
    'mock' => (bool) env('ONEPAY_MOCK', true),

    'vnd_per_usd' => (float) env('ONEPAY_VND_PER_USD', 25000),
    'transaction_fee_rate' => (float) env('ONEPAY_TRANSACTION_FEE_RATE', 0),

    'usd' => [
        'merchant_id' => env('ONEPAY_USD_MERCHANT_ID', 'TESTUSD'),
        'access_code' => env('ONEPAY_USD_ACCESS_CODE', 'access-usd'),
        'hash_code' => env('ONEPAY_USD_HASH_CODE', 'hash-usd-secret'),
        'payment_url' => env('ONEPAY_USD_PAYMENT_URL', 'https://mtf.onepay.vn/paygate/vpcpay.op'),
    ],

    'vnd' => [
        'merchant_id' => env('ONEPAY_VND_MERCHANT_ID', 'TESTVND'),
        'access_code' => env('ONEPAY_VND_ACCESS_CODE', 'access-vnd'),
        'hash_code' => env('ONEPAY_VND_HASH_CODE', 'hash-vnd-secret'),
        'payment_url' => env('ONEPAY_VND_PAYMENT_URL', 'https://mtf.onepay.vn/paygate/vpcpay.op'),
    ],

    'currency' => env('ONEPAY_CURRENCY', 'VND'),

    'return_url' => env('ONEPAY_RETURN_URL', '/payment/onepay/return'),
    'callback_url' => env('ONEPAY_CALLBACK_URL', '/payment/onepay/callback'),
];
