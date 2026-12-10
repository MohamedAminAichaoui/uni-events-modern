<?php

return [

    /*
     * Passwords are hashed with Argon2id, the strongest algorithm Laravel supports.
     * If your PHP has no Argon2 support, put HASH_DRIVER=bcrypt in .env.
     */
    'driver' => env('HASH_DRIVER', 'argon2id'),

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', false),
        'limit' => env('BCRYPT_LIMIT', null),
    ],

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536),
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),
        // false = old bcrypt passwords still work, then are upgraded to Argon2id at the next login.
        'verify' => env('HASH_VERIFY', false),
    ],

    // Re-hash a password with the current algorithm when the user logs in.
    'rehash_on_login' => true,

];
