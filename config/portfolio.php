<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Locales & Directionality
    |--------------------------------------------------------------------------
    */
    'default_locale' => 'en',
    'locales' => [
        'en' => [
            'code' => 'en',
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
            'og_locale' => 'en_US',
        ],
        'fr' => [
            'code' => 'fr',
            'name' => 'French',
            'native' => 'Français',
            'dir' => 'ltr',
            'og_locale' => 'fr_FR',
        ],
        'ar' => [
            'code' => 'ar',
            'name' => 'Arabic',
            'native' => 'العربية',
            'dir' => 'rtl',
            'og_locale' => 'ar_TN',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact & CV Placeholders
    |--------------------------------------------------------------------------
    | PLACEHOLDER NOTICE: Update these values in .env or directly here once
    | Salem Khmis provides his final official contact channels and CV PDF.
    */
    'contact' => [
        'email' => env('CONTACT_RECIPIENT_EMAIL', 'contact@salemkhmis-pottery.example'),
        'email_is_placeholder' => env('CONTACT_RECIPIENT_EMAIL', 'contact@salemkhmis-pottery.example') === 'contact@salemkhmis-pottery.example',
        // PLACEHOLDER: Replace with Salem Khmis's real WhatsApp number
        'whatsapp_display' => env('SALEM_WHATSAPP_DISPLAY', '+216 00 000 000'),
        'whatsapp_url' => env('SALEM_WHATSAPP_URL', 'https://wa.me/21600000000'),
        'whatsapp_is_placeholder' => env('SALEM_WHATSAPP_DISPLAY', '+216 00 000 000') === '+216 00 000 000',
        // PLACEHOLDER: Replace with Salem Khmis's real LinkedIn profile URL
        'linkedin_url' => env('SALEM_LINKEDIN_URL', 'https://www.linkedin.com/in/salem-khmis-placeholder'),
        'linkedin_is_placeholder' => env('SALEM_LINKEDIN_URL', 'https://www.linkedin.com/in/salem-khmis-placeholder') === 'https://www.linkedin.com/in/salem-khmis-placeholder',
        // PLACEHOLDER: Replace file at public/media/cv/salem-khmis-cv-placeholder.pdf
        'cv_path' => '/media/cv/salem-khmis-cv-placeholder.pdf',
        'cv_filename' => 'Salem-Khmis-Potter-CV.pdf',
        'cv_is_placeholder' => true,
    ],
];
