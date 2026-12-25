<?php

return [


    'internship' => [
        'api_key' => env('INTERNSHIP_API_KEY'),
    ],

    'shine_link' => [
        'key' => env('SHINE_LINK_KEY'),
    ],

    'resume_parser' => [
        'url' => env('RESUME_PARSER_URL'),   // astro-buddy parse endpoint
        'key' => env('RESUME_PARSER_KEY'),   // agar auth header lagta hai
    ],

    'resume_api' => [
        'base' => env('RESUME_API_BASE', 'https://astro-buddy.in/django/api/resumes'),
        'key'  => env('RESUME_API_KEY'),
    ],

    'razorpay' => [
        'key'    => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'wf_whatsapp' => [
        'base_url' => env('WF_WHATSAPP_BASE_URL', 'https://wfadmanager.astro-buddy.in/api/v1'),
        'api_key' => env('WF_WHATSAPP_API_KEY'),       // wfk_...
        'api_secret' => env('WF_WHATSAPP_API_SECRET'), // wfs_... (server side only)
        'config_id' => env('WF_WHATSAPP_CONFIG_ID'),   // from: php artisan wf-whatsapp:numbers
        'source_app' => env('WF_WHATSAPP_SOURCE_APP', 'ats'),
        'franchise_source_app' => 'franchise-onrole',
        'timeout' => (int) env('WF_WHATSAPP_TIMEOUT', 30),
        'report_base_url' => env('WHATSAPP_REPORT_API_URL', 'https://wfadmanager.astro-buddy.in'),
        'report_api_key' => env('WHATSAPP_REPORT_API_KEY'),
        'chrome_source_app' => 'chrome_extention',
    ],

    'franchise_cv' => [
        'deadline_hours' => env('FRANCHISE_CV_DEADLINE_HOURS', 48),
    ],

];
