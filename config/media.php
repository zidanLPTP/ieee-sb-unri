<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Driver Penyimpanan Media
    |--------------------------------------------------------------------------
    |
    | Mengatur driver media aktif: "local", "r2", atau "cloudinary".
    | Pengembangan lokal secara default memakai "local".
    |
    */
    'driver' => env('MEDIA_DRIVER', 'local'),

    'r2' => [
        'access_key_id' => env('R2_ACCESS_KEY_ID'),
        'secret_access_key' => env('R2_SECRET_ACCESS_KEY'),
        'bucket' => env('R2_BUCKET'),
        'endpoint' => env('R2_ENDPOINT'),
        'public_url' => env('R2_PUBLIC_URL'),
        'region' => 'auto',
    ],

    'cloudinary' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key' => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
        'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
    ],
];
