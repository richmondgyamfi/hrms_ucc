<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | The app authenticates against the legacy `user` table, whose passwords are
    | a mix of bcrypt, unsalted MD5 and plaintext. The `legacy` driver
    | (App\Auth\LegacyHasher) verifies all three but always writes bcrypt, so
    | new and reset passwords are properly hashed.
    |
    | Supported: "legacy", "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => env('HASH_DRIVER', 'legacy'),

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', true),
    ],

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536),
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    | We do NOT rehash on login: a non-bcrypt password must be replaced by the
    | owner through the forced change-password flow, not silently upgraded, so
    | that plaintext/MD5 accounts are made to choose a new secret.
    */

    'rehash_on_login' => false,

];
