<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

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
        'key' => env('RAZORPAY_KEY'),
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

    'whatsapp' => [
        'token' => env('WHATSAPP_TOKEN'),
        'phone_id' => env('WHATSAPP_PHONE_ID'),
        'version' => env('WHATSAPP_VERSION'),
        'template' => env('WHATSAPP_TEMPLATE'),
        'template_lang' => env('WHATSAPP_TEMPLATE_LANG'),
        'track_base_url' => env('WHATSAPP_TRACKING_URL', 'https://wfadmanager.astro-buddy.in'),
        'track_api_key' => env('WHATSAPP_TRACKING_API_KEY'),
        'source_app' => env('WHATSAPP_TRACKING_SOURCE_APP'),
    ],

    // 'payroll' => [
    //     'url' => env('PAYROLL_API_BASE_URL', 'https://whiteforcepayroll.com/admin/api'),
    // ],

    'wf_whatsapp' => [
        'base_url' => env('WF_WHATSAPP_BASE_URL', 'https://wfadmanager.astro-buddy.in/api/v1'),
        'api_key' => env('WF_WHATSAPP_API_KEY'),       // wfk_...
        'api_secret' => env('WF_WHATSAPP_API_SECRET'), // wfs_... (server side only)
        'config_id' => env('WF_WHATSAPP_CONFIG_ID'),   // from: php artisan wf-whatsapp:numbers
        'source_app' => env('WF_WHATSAPP_SOURCE_APP', 'ats'),
        'timeout' => (int) env('WF_WHATSAPP_TIMEOUT', 30),
    ],

    'payroll' => [
        'url' => env('PAYROLL_API_BASE_URL', 'https://whiteforcepayroll.com/admin/api'),
        'key' => env('PAYROLL_API_KEY'),
        'incentive_min_attendance_days' => (int) env('INCENTIVE_MIN_ATTENDANCE_DAYS', 5),
        // On-Role incentive: an invoice counts as realised only when |pending amount| <= this (₹)
        'invoice_paid_tolerance' => (float) env('INCENTIVE_INVOICE_PAID_TOLERANCE', 100),
    ],


    'candidate_api' => [
        'API_KEY' => env('API_KEY'),
    ],

    'resume_redaction' => [
        'url' => env('RESUME_REDACTION_URL', 'https://pdf-editor.astro-buddy.in/api/v1/resume/process'),
        'key' => env('RESUME_REDACTION_API_KEY'),
    ],

    'whiteforce_posters' => [
        'page_id' => env('WHITEFORCE_POSTERS_FB_PAGE_ID', '100158924961655'),
        'api_version' => env('WHITEFORCE_POSTERS_FB_API_VERSION', 'v25.0'),
        'token' => env('WHITEFORCE_POSTERS_FB_TOKEN'),
    ],
    
    'wira' => [
        'base_url' => env('WIRA_AI_BASE_URL', 'https://wira-ai.com/call'),
        'api_key' => env('WIRA_AI_API_KEY'),

        // Second AI call (outbound-interview-confirmation) for eligible interested candidates
        'interview_confirmation' => [
            'enabled' => env('WIRA_CONFIRMATION_ENABLED', false),
            // 2nd call goes delay_minutes after the screening call; calls only run window_start–window_end IST,
            // anything later moves to the next morning
            'paused' => filter_var(env('WIRA_CONFIRMATION_PAUSED', true), FILTER_VALIDATE_BOOLEAN),

            'delay_minutes' => (int) env('WIRA_CONFIRMATION_DELAY_MINUTES', 120),
            'window_start' => env('WIRA_CONFIRMATION_WINDOW_START', '10:00'),
            'window_end' => env('WIRA_CONFIRMATION_WINDOW_END', '19:00'),
            'max_attempts' => (int) env('WIRA_CONFIRMATION_MAX_ATTEMPTS', 3),
            'retry_after_minutes' => (int) env('WIRA_CONFIRMATION_RETRY_AFTER_MINUTES', 180),
            'lookback_days' => (int) env('WIRA_CONFIRMATION_LOOKBACK_DAYS', 2),
            'dispatch_batch' => (int) env('WIRA_CONFIRMATION_DISPATCH_BATCH', 50),
        ],

        // Reminder call (outbound-interview-reminder) before a pipeline interview
        'interview_reminder' => [
            'enabled' => env('WIRA_REMINDER_ENABLED', true),
            // Call lead_minutes before the interview; WIRA only dials window_start–window_end IST.
            // Morning interviews too early for that are called at window_start, or previous_day_time the day before
            'lead_minutes' => (int) env('WIRA_REMINDER_LEAD_MINUTES', 120),
            'min_gap_minutes' => (int) env('WIRA_REMINDER_MIN_GAP_MINUTES', 30),
            'window_start' => env('WIRA_REMINDER_WINDOW_START', '10:00'),
            'window_end' => env('WIRA_REMINDER_WINDOW_END', '20:00'),
            'previous_day_time' => env('WIRA_REMINDER_PREVIOUS_DAY_TIME', '19:00'),
            'lookahead_days' => (int) env('WIRA_REMINDER_LOOKAHEAD_DAYS', 2),
            'language' => env('WIRA_REMINDER_LANGUAGE', 'hi'),
            'dispatch_batch' => (int) env('WIRA_REMINDER_DISPATCH_BATCH', 50),
            'poll_pages' => (int) env('WIRA_REMINDER_POLL_PAGES', 5),
            'results_url' => env('WIRA_RESULTS_URL', 'https://astro-buddy.in/AI/candidates-with-calls'),
        ],

    ],
];
