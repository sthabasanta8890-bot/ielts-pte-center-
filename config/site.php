<?php

// Default business details. Staff can override every value in Admin → Site settings.
// IMPORTANT: confirm these with the institute before going live.
return [
    'defaults' => [
        'name' => 'IELTS PTE Center',
        'phone' => '+977 980-1117388',
        'email' => 'info@ieltsptecenter.com.np',
        'address' => 'Gangabu, Kathmandu',
        'hours' => '',
        'whatsapp' => '9779801117388',
        'map_query' => 'Gangabu, Kathmandu, Nepal',
        // Opened when a visitor clicks the address.
        'map_url' => 'https://maps.google.com/?cid=3147952279896546773',
        'facebook' => '',
        'youtube' => '',
        'instagram' => '',
        'linkedin' => '',
        'video_url' => '',
        'google_rating' => '',
        'google_review_count' => '',
        'google_reviews_url' => '',
        'hero_image' => '',
        'stat_1_value' => 'IELTS & PTE',
        'stat_1_label' => 'Preparation classes',
        'stat_2_value' => 'Mock Tests',
        'stat_2_label' => 'Exam-style practice',
        'stat_3_value' => 'Top Study',
        'stat_3_label' => 'Destinations',
        'stat_4_value' => 'Free',
        'stat_4_label' => 'First consultation',
    ],

    // Where new website inquiries are emailed. Leave empty to only store them.
    'notify_email' => env('INQUIRY_NOTIFY_EMAIL'),
];
