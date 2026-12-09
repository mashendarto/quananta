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
];
