<?php

return [

    /*
     * Enable / disable Google2FA.
     */
    'enabled' => env('OTP_ENABLED', true),

    /*
     * Lifetime in minutes.
     * 0 means the OTP session does not expire through this setting.
     */
    'lifetime' => env('OTP_LIFETIME', 0),

    /*
     * Renew lifetime at every new request.
     */
    'keep_alive' => env('OTP_KEEP_ALIVE', true),

    /*
     * Authentication container binding.
     */
    'auth' => 'auth',

    /*
     * Authentication guard.
     */
    'guard' => '',

    /*
     * Two-factor verified session variable.
     */
    'session_var' => 'google2fa',

    /*
     * One-time password request input name.
     */
    'otp_input' => 'one_time_password',

    /*
     * One-time password validation window.
     */
    'window' => 1,

    /*
     * Forbid reuse of previously accepted OTPs.
     */
    'forbid_old_passwords' => false,

    /*
     * NEYBA's existing database column for the authenticator secret.
     */
    'otp_secret_column' => 'two_factor_secret',

    /*
     * OTP verification view.
     */
    'view' => 'google2fa.index',

    /*
     * OTP error messages.
     */
    'error_messages' => [
        'wrong_otp' => 'The authentication code you entered is incorrect.',
        'cannot_be_empty' => 'The authentication code cannot be empty.',
        'unknown' => 'An unexpected error occurred. Please try again.',
    ],

    /*
     * Throw exceptions or fire events.
     */
    'throw_exceptions' => env('OTP_THROW_EXCEPTION', true),

    /*
     * QR-code image backend.
     */
    'qrcode_image_backend' =>
        \PragmaRX\Google2FALaravel\Support\Constants::QRCODE_IMAGE_BACKEND_SVG,

];
