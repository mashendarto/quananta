<?php

return [
    /*
     * Short display name used by the typographic wordmark and the copyright
     * line. The legal/app name can be longer ("Quananta Financial Consulting");
     * the chrome lockup is always the first word.
     */
    'brand_name' => env('SITE_BRAND_NAME', 'Quananta'),

    /*
     * Homepage hero metrics.
     *
     * PLACEHOLDER values — pending client sign-off. Do not change these
     * numbers without written confirmation from the client.
     */
    'metrics' => [
        'structured_financing' => 'Rp 2T+',
        'bank_institutions' => '15+',
        'approval_rate' => '92%',
    ],

    /*
     * Photography for the approved Home design (design/stitch/home/v1).
     *
     * These are the comp's photos in the comp's order, versioned under
     * public/images/home so Home matches the approved screen on any install.
     * They are a design stand-in: an editorial upload on the model always wins,
     * and the listing pages stay photo-free until their own gate decides how
     * those cards carry images (responsive sources, AVIF, aspect ratios).
     */
    /* Decorative band between the services search strip and the index.
       Swappable without touching the view; must stay a 3:1 crop with no
       people or readable text. */
    'services_index_band' => 'images/services/index-band.webp',

    'home_media' => [
        'case_studies' => [
            ['hero' => 'images/home/case-1-hero.webp', 'card' => 'images/home/case-1-hero.webp'],
            ['hero' => 'images/home/case-2-card.webp', 'card' => 'images/home/case-2-card.webp'],
            ['hero' => 'images/home/case-3-card.webp', 'card' => 'images/home/case-3-card.webp'],
        ],
        'posts' => [
            ['card' => 'images/home/insight-1-card.webp'],
            ['card' => 'images/home/insight-2-card.webp'],
            ['card' => 'images/home/insight-3-card.webp'],
        ],
    ],
];
