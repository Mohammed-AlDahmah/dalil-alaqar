<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media Disk Configuration
    |--------------------------------------------------------------------------
    |
    | هنا تحدد الـ disk المستخدم لتخزين الوسائط.
    | لتغيير مكان التخزين (مثلاً S3 أو Cloudflare R2)، غيّر هذا القيمة فقط.
    |
    | الخيارات: 'public', 's3', 'r2', أو أي disk معرّف في config/filesystems.php
    |
    */
    'disk' => env('MEDIA_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Media Collections
    |--------------------------------------------------------------------------
    |
    | تعريف مركزي لأنواع المجموعات المتاحة في النظام.
    |
    */
    'collections' => [
        'primary_image' => [
            'single' => true,
            'accepted_mimes' => ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'],
            'max_size' => 5120, // 5MB
            'fallback_url' => '/images/default-property.png',
        ],
        'gallery' => [
            'single' => false,
            'accepted_mimes' => ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'],
            'max_size' => 5120, // 5MB
            'max_files' => 20,
        ],
        'video' => [
            'single' => true,
            'accepted_mimes' => ['video/mp4', 'video/webm', 'video/ogg'],
            'max_size' => 51200, // 50MB
        ],
        'logo' => [
            'single' => true,
            'accepted_mimes' => ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'],
            'max_size' => 2048, // 2MB
            'fallback_url' => '/images/default-office-logo.png',
        ],
        'banner' => [
            'single' => true,
            'accepted_mimes' => ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'],
            'max_size' => 5120, // 5MB
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Conversions
    |--------------------------------------------------------------------------
    |
    | تحويلات الصور (thumbnails) — يمكن تفعيلها لاحقاً.
    |
    */
    'conversions' => [
        'thumb' => ['width' => 200, 'height' => 200],
        'medium' => ['width' => 600, 'height' => 400],
        'large' => ['width' => 1200, 'height' => 800],
    ],
];
