<?php

return [

    'default' => 'app',

    'projects' => [
        'app' => [
            'credentials' => env('FIREBASE_CREDENTIALS', storage_path('app/firebase/service-account.json')),

            'database' => [
                'url' => env('FIREBASE_DATABASE_URL'),
            ],

            'firestore' => [
                'database' => env('FIREBASE_FIRESTORE_DATABASE', '(default)'),
            ],

            'storage' => [
                'default_bucket' => env('FIREBASE_STORAGE_BUCKET'),
            ],

            'cache_store' => env('FIREBASE_CACHE_STORE', 'file'),

            'logging' => [
                'http_log_channel' => env('FIREBASE_HTTP_LOG_CHANNEL'),
                'http_debug_log_channel' => env('FIREBASE_HTTP_DEBUG_LOG_CHANNEL'),
            ],
        ],
    ],

];