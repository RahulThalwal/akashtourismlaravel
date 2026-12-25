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

    'tagline' => 'Discover North India at Your Own Pace, with Journeys Made Just for You.',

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

    // Promises the homepage makes. Each is shown only when set to true by the owner.
    // All are off until confirmed (Phase 2 answers left every one blank).
    'claims' => [
        // "Private, never a group bus. The car is yours all day." (promise row, paths)
        'private_car_all_day' => false,
        // "The price we quote is the price you pay." (promise row)
        'quoted_price_is_final' => false,
        // "Message us on WhatsApp during the trip." (promise row)
        'whatsapp_help_during_trip' => false,
        // "You have the name, number and car details before you land." (how it works, step 4)
        'driver_details_before_arrival' => false,
        // "Your local guide meets you at the gate." (what one day looks like, Taj Mahal)
        'local_guide_at_taj' => false,
        // "We plan the route, hotels and guides around you." (homepage hero; otherwise "route and hotels")
        'guides_arranged' => false,
    ],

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
