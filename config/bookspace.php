<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Initial Admin Account Configuration
    |--------------------------------------------------------------------------
    |
    | Nilai ini dibaca dari environment (.env) saat menjalankan AdminSeeder.
    | Jangan menuliskan password admin secara permanen di dalam source code.
    |
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator BookSpace'),
        'username' => env('ADMIN_USERNAME', 'admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
