<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Messenger display name
    |--------------------------------------------------------------------------
    */
    'name' => env('CHATIFY_NAME', 'Chatify Messenger'),

    /*
    |--------------------------------------------------------------------------
    | Storage disk for uploaded files & images
    |--------------------------------------------------------------------------
    */
    'storage_disk_name' => env('CHATIFY_STORAGE_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Routes configuration
    |--------------------------------------------------------------------------
    */
    'routes' => [
        'custom' => env('CHATIFY_CUSTOM_ROUTES', false),
        'prefix' => env('CHATIFY_ROUTES_PREFIX', 'chatify'),
        'middleware' => ['web', 'auth'], // Pastikan pakai auth untuk keamanan
        'namespace' => 'Chatify\Http\Controllers',
    ],

    'api_routes' => [
        'prefix' => env('CHATIFY_API_ROUTES_PREFIX', 'chatify/api'),
        'middleware' => ['api'],
        'namespace' => 'Chatify\Http\Controllers\Api',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pusher / Real-time settings
    |--------------------------------------------------------------------------
    */
    'pusher' => [
        'debug' => env('APP_DEBUG', false),
        'key' => env('PUSHER_APP_KEY'),
        'secret' => env('PUSHER_APP_SECRET'),
        'app_id' => env('PUSHER_APP_ID'),
        'options' => [
            'cluster' => env('PUSHER_APP_CLUSTER', 'mt1'),
            'host' => env('PUSHER_HOST', null),
            'port' => env('PUSHER_PORT', 443),
            'scheme' => env('PUSHER_SCHEME', 'https'),
            'encrypted' => true,
            'useTLS' => env('PUSHER_SCHEME', 'https') === 'https',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User model and avatar
    |--------------------------------------------------------------------------
    */
    'user_model' => App\Models\User::class, // Sesuai Breeze
    'user_avatar' => [
        'folder' => 'users-avatar',  // di storage/app/public
        'default' => 'avatar.png',   // default avatar
    ],

    /*
    |--------------------------------------------------------------------------
    | Gravatar (fallback avatars)
    |--------------------------------------------------------------------------
    */
    'gravatar' => [
        'enabled' => true,
        'image_size' => 200,
        'imageset' => 'identicon', // identicon, monsterid, wavatar, mp, 404
    ],

    /*
    |--------------------------------------------------------------------------
    | Attachments
    |--------------------------------------------------------------------------
    */
    'attachments' => [
        'folder' => 'attachments',
        'download_route_name' => 'attachments.download',
        'allowed_images' => ['png', 'jpg', 'jpeg', 'gif'],
        'allowed_files' => ['zip', 'rar', 'txt', 'pdf', 'docx'],
        'max_upload_size' => env('CHATIFY_MAX_FILE_SIZE', 150), // MB
    ],

    /*
    |--------------------------------------------------------------------------
    | Messenger colors
    |--------------------------------------------------------------------------
    */
    'colors' => [
        '#2180f3',
        '#2196F3',
        '#00BCD4',
        '#3F51B5',
        '#673AB7',
        '#4CAF50',
        '#FFC107',
        '#FF9800',
        '#ff2522',
        '#9C27B0',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sounds (for notifications)
    |--------------------------------------------------------------------------
    */
    'sounds' => [
        'enabled' => true,
        'public_path' => 'sounds/chatify',
        'new_message' => 'new-message-sound.mp3',
    ],

];
