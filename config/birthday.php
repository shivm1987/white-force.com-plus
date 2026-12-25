<?php

return [

    // Only these user ids can open Birthday Wishes, send wishes and see the reminder popup.
    'operators' => array_map('intval', array_filter(explode(',', (string) env('BIRTHDAY_OPERATOR_IDS', '103,1031')))),

    // Your existing partner layout + the section name it yields for page content.
    'layout'  => env('BIRTHDAY_LAYOUT', 'layouts.app'),
    'section' => env('BIRTHDAY_SECTION', 'content'),

    // Column in `clients` table that holds the client's display name.
    'client_name_column' => env('BIRTHDAY_CLIENT_NAME_COLUMN', 'name'),

    // Column in `users` table that holds the mobile number (leave as is if none, WhatsApp is then skipped for users).
    'user_mobile_column' => env('BIRTHDAY_USER_MOBILE_COLUMN', 'contact'),

    // A missed birthday keeps showing in the reminder popup for this many days.
    'missed_window_days' => 2,

    // SMTP per account_type used in email_app_password
    'smtp' => [
        'gmail' => ['host' => 'smtp.gmail.com', 'port' => 587, 'encryption' => 'tls'],
        'zoho'  => ['host' => env('BIRTHDAY_ZOHO_HOST', 'smtp.zoho.in'), 'port' => 587, 'encryption' => 'tls'],
    ],

    // Meta WhatsApp Cloud API (template message with ONE body variable = person's name).
    'whatsapp' => [
        'enabled'         => (bool) env('BIRTHDAY_WA_ENABLED', true),
        'token'           => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'template'        => env('BIRTHDAY_WA_TEMPLATE', 'birthday_wishes'),
        'language'        => env('BIRTHDAY_WA_LANG', 'en'),
        'api_version'     => env('WHATSAPP_API_VERSION', 'v20.0'),
    ],
];
