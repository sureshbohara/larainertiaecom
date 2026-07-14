<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, displayed in notifications
    | or other UI elements. Set this in your ".env" file using APP_NAME.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the environment (e.g., local, production) your
    | application is running in. Set this in your ".env" file using APP_ENV.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, detailed error messages with stack traces are shown for
    | errors. Disable in production for a generic error page. Set using
    | APP_DEBUG in your ".env" file.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by Artisan commands to generate URLs. Set this to the
    | root of your application in your ".env" file using APP_URL.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | The default timezone for PHP date and time functions. Set to UTC by
    | default for consistency. Override in ".env" using APP_TIMEZONE.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The default locale for translations and localization. Set using
    | APP_LOCALE in ".env". The fallback locale is used when translations
    | are missing.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | The encryption key used by Laravel's encryption services. Must be a
    | random 32-character string. Set in ".env" using APP_KEY. Previous keys
    | are used for decrypting old data during key rotation.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | Determines how maintenance mode status is managed. The "cache" driver
    | supports multi-machine setups, while "file" is simpler. Set using
    | APP_MAINTENANCE_DRIVER and APP_MAINTENANCE_STORE in ".env".
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'file'), // Default to "file" for consistency
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination Configuration
    |--------------------------------------------------------------------------
    |
    | Defines the default number of records per page for paginated queries.
    | Used by models like Banner for consistent pagination. Set using
    | PAGINATION_PER_PAGE in ".env".
    |
    */

    'pagination' => [
        'per_page' => env('PAGINATION_PER_PAGE', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Configuration
    |--------------------------------------------------------------------------
    |
    | Defines the default image and storage path for user-uploaded images,
    | such as banners. Set using APP_DEFAULT_IMAGE and APP_IMAGE_PATH in ".env".
    |
    */

    'default_image' => env('APP_DEFAULT_IMAGE', 'default/noimage.png'),
    'image_path' => env('APP_IMAGE_PATH', 'images/'),

    /*
    |--------------------------------------------------------------------------
    | Banner Configuration
    |--------------------------------------------------------------------------
    |
    | Defines settings specific to the banner feature, such as allowed image
    | mime types and maximum file size. Set using environment variables in ".env".
    |
    */


];