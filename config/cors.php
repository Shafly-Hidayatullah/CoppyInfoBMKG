<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CORS Paths
    |--------------------------------------------------------------------------
    |
    | Anda dapat menentukan path mana yang harus mengaktifkan CORS.
    | 'api/*' adalah pengaturan umum untuk API.
    |
    */

    'paths' => ['api/*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Methods
    |--------------------------------------------------------------------------
    |
    | Menentukan metode HTTP mana (GET, POST, PUT, dll.) yang diizinkan.
    | Menggunakan ['*'] akan mengizinkan semuanya.
    |
    */

    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    |
    | Ini adalah bagian terpenting. Ini menentukan domain frontend mana
    | yang boleh mengakses API Anda.
    |
    | ['*'] berarti "izinkan semua domain" (bagus untuk development).
    |
    */

    'allowed_origins' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins Patterns
    |--------------------------------------------------------------------------
    |
    | Anda dapat menggunakan regex untuk mencocokkan subdomain, 
    | misalnya: ['//.*\.example\.com'].
    |
    */

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed Headers
    |--------------------------------------------------------------------------
    |
    | Header HTTP tambahan yang boleh ada saat request.
    | ['*'] akan mengizinkan semua header (seperti 'Authorization' untuk login).
    |
    */

    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Exposed Headers
    |--------------------------------------------------------------------------
    |
    | Header kustom yang ingin Anda ekspos ke frontend.
    | Biasanya dikosongkan.
    |
    */

    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Max Age
    |--------------------------------------------------------------------------
    |
    | Durasi (detik) hasil pre-flight request boleh di-cache oleh browser.
    | 0 berarti tidak di-cache.
    |
    */

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Supports Credentials
    |--------------------------------------------------------------------------
    |
    | Setel ke true jika frontend Anda perlu mengirim cookie 
    | (misalnya untuk otentikasi).
    |
    */

    'supports_credentials' => false,

];