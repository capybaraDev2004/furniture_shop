<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MOMO Payment Configuration
    |--------------------------------------------------------------------------
    |
    | Cấu hình cho thanh toán MOMO Credit Card - Phiên bản mới với endpoint v2
    |
    */

    // Thông tin đối tác MOMO (Test Environment)
    'partner_code' => env('MOMO_PARTNER_CODE', 'MOMOBKUN20180529'),
    'access_key' => env('MOMO_ACCESS_KEY', 'klm05TvNBzhg7h7j'),
    'secret_key' => env('MOMO_SECRET_KEY', 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa'),
    
    // Thông tin đối tác bổ sung
    'partner_name' => env('MOMO_PARTNER_NAME', 'KitchenHood Pro'),
    'store_id' => env('MOMO_STORE_ID', 'Store_01'),
    
    // Endpoint MOMO (sandbox cho development) - Endpoint v2 mới
    'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
    
    // URLs callback và IPN
    'return_url' => env('MOMO_RETURN_URL', 'http://127.0.0.1:8000/payment/momo/callback'),
    'notify_url' => env('MOMO_NOTIFY_URL', 'http://127.0.0.1:8000/payment/momo/ipn'),
    
    // Cấu hình request
    'request_type' => env('MOMO_REQUEST_TYPE', 'payWithMoMoATM'),
    'language' => env('MOMO_LANGUAGE', 'vi'),
    'min_amount' => env('MOMO_MIN_AMOUNT', 1000), // Số tiền tối thiểu cho test
    
    // Bank codes cho ATM
    'bank_codes' => [
        'VIETCOMBANK' => 'VIETCOMBANK',
        'AGRIBANK' => 'AGRIBANK',
        'BIDV' => 'BIDV',
        'VIETINBANK' => 'VIETINBANK',
        'TECHCOMBANK' => 'TECHCOMBANK',
        'ACB' => 'ACB',
        'SACOMBANK' => 'SACOMBANK',
        'MB' => 'MB',
        'VPBANK' => 'VPBANK',
    ],
    
    // Bank code mặc định cho ATM
    'default_bank_code' => env('MOMO_DEFAULT_BANK_CODE', 'VIETCOMBANK'),
    
    // Cấu hình timeout và retry
    'timeout' => env('MOMO_TIMEOUT', 30),
    'retry_times' => env('MOMO_RETRY_TIMES', 3),
    
    // Debug mode
    'debug' => env('MOMO_DEBUG', true),
];
