<?php

/*
|--------------------------------------------------------------------------
| Site settings
|--------------------------------------------------------------------------
|
| The single place for the brand name, contact details and confirmed facts.
| Views read these values; no contact detail is typed into Blade.
|
| A value of null means "not confirmed yet": the matching block is hidden.
| Missing facts are listed in CONTENT-NEEDED.md.
|
*/

return [

    'name' => env('SITE_NAME', 'Akash Journey'),

    'tagline' => 'Private North India tours with your own car and driver',

    'email' => env('SITE_EMAIL', 'info@akashjourney.com'),

    // E.164 format for tel: links, and a readable version for display.
    'phone' => env('SITE_PHONE', '+919459232875'),
    'phone_display' => env('SITE_PHONE_DISPLAY', '+91 94592 32875'),

    // Digits only, country code first, as wa.me expects.
    'whatsapp' => env('SITE_WHATSAPP', '919459232875'),

    // Office address lines. Hidden until confirmed.
    'address' => null,

    // For example "within one working day". Hidden until confirmed.
    'reply_time' => null,

    // Named contact person shown on the homepage. Hidden until supplied.
    // Shape: ['name' => '', 'role' => '', 'photo' => 'images/...', 'whatsapp' => '91...']
    'contact_person' => null,

    // Short facts for the promise row. Only confirmed facts go here.
    'promises' => [],

    // Public pages that are built but not published until content is supplied.
    'booking_terms_published' => false,

    'leads' => [
        // Where new enquiries are sent.
        'notify_email' => env('LEADS_NOTIFY_EMAIL', 'info@akashjourney.com'),

        // "sync" sends both emails during the request (no queue worker needed).
        // "queue" pushes them onto the queue; run a worker or a cron job.
        // In both modes the lead is saved before any email is attempted.
        'mail_mode' => env('LEADS_MAIL_MODE', 'sync'),
    ],

    'analytics' => [
        // GA4 measurement ID. Nothing loads when empty.
        'ga4_id' => env('GA4_ID'),
    ],

];
