<?php

return [

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // DuitNow was referenced in the original config.php as placeholder
    // constants only (no real gateway call existed anywhere in the
    // codebase). Kept here as a stub for whichever real payment gateway
    // credentials replace it; CheckoutController currently simulates the
    // payment step rather than calling an external API.
    'duitnow' => [
        'merchant_id' => env('DUITNOW_MERCHANT_ID'),
        'api_key' => env('DUITNOW_API_KEY'),
    ],

];
