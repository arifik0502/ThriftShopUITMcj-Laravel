<?php

use Illuminate\Support\Str;

return [

    // Original app used PHP's native session with a 30-minute idle
    // regeneration window; Laravel's session lifetime + expire_on_close
    // combination reproduces that behaviour declaratively.
    'driver' => env('SESSION_DRIVER', 'database'),

    'lifetime' => (int) env('SESSION_LIFETIME', 30),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    'encrypt' => env('SESSION_ENCRYPT', false),

    'files' => storage_path('framework/sessions'),

    'connection' => env('SESSION_CONNECTION'),

    'table' => env('SESSION_TABLE', 'sessions'),

    'store' => env('SESSION_STORE'),

    'lottery' => [2, 100],

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    'path' => env('SESSION_PATH', '/'),

    'domain' => env('SESSION_DOMAIN'),

    // Original: ini_set('session.cookie_secure', 0) — kept false by default
    // for local/HTTP dev, should be forced true behind HTTPS in production.
    'secure' => env('SESSION_SECURE_COOKIE', false),

    // Original: ini_set('session.cookie_httponly', 1)
    'http_only' => env('SESSION_HTTP_ONLY', true),

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
