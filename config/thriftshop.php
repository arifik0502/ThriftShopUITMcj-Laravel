<?php

return [

    /*
     * Email domains allowed to register/login as a student vs an admin.
     * Mirrors ALLOWED_STUDENT_DOMAIN / ALLOWED_STAFF_DOMAIN /
     * ALLOWED_ADMIN_DOMAIN from the original config.php, now configurable
     * via .env instead of being baked into source.
     */
    'student_email_domain' => env('ALLOWED_STUDENT_EMAIL_DOMAIN', '@student.uitm.edu.my'),
    'staff_email_domain' => env('ALLOWED_STAFF_EMAIL_DOMAIN', '@uitm.edu.my'),
    'admin_email_domain' => env('ALLOWED_ADMIN_EMAIL_DOMAIN', '@admin.thrift.com'),

    /*
     * How long a 6-digit email verification code stays valid, in minutes.
     * Original: 5 minutes (time() + 300).
     */
    'verification_code_ttl_minutes' => 5,

    /*
     * Minimum seconds between "resend code" requests.
     */
    'verification_resend_cooldown_seconds' => 30,

    /*
     * Login lockout policy. Original: 5 attempts -> 15 minute lock.
     */
    'max_login_attempts' => 5,
    'lockout_minutes' => 15,

    /*
     * Flat booking price per passenger for the ticket module.
     * Original: hardcoded 50.00 in ticket.php.
     */
    'ticket_price_per_passenger' => 50.00,

    /*
     * Max upload size (bytes) and allowed mime types for product images,
     * avatars, and chat attachments. Original: 5MB / jpeg,png,gif.
     */
    'max_upload_bytes' => 5 * 1024 * 1024,
    'allowed_image_mimes' => ['image/jpeg', 'image/png', 'image/gif'],

];
