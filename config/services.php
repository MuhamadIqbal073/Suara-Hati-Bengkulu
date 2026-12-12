<?php
return [
    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'resend' => ['key' => env('RESEND_KEY')],
    'ses' => ['key' => env('AWS_ACCESS_KEY_ID'), 'secret' => env('AWS_SECRET_ACCESS_KEY'), 'region' => env('AWS_DEFAULT_REGION', 'us-east-1')],
    'event_bank' => [
        'name' => env('EVENT_BANK_NAME', 'ISI NAMA BANK'),
        'account' => env('EVENT_BANK_ACCOUNT', 'ISI NOMOR REKENING'),
        'holder' => env('EVENT_BANK_HOLDER', 'ISI NAMA PEMILIK REKENING'),
    ],
];
