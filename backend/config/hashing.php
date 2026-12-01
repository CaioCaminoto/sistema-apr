<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default hash driver that will be used to hash
    | passwords for your application. By default, the bcrypt algorithm is
    | used; however, you remain free to modify this option if you wish.
    |
    | Supported: "bcrypt", "argon", "argon2id"
    |
    */

    'driver' => env('HASH_DRIVER', 'bcrypt'),

    /*
    |--------------------------------------------------------------------------
    | Bcrypt Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Bcrypt algorithm. This will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => env('HASH_VERIFY', true),
        'limit' => env('BCRYPT_LIMIT', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Argon Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration options that should be used when
    | passwords are hashed using the Argon algorithm. These will allow you
    | to control the amount of time it takes to hash the given password.
    |
    */

    'argon' => [
        'memory' => env('ARGON_MEMORY', 65536),
        'threads' => env('ARGON_THREADS', 1),
        'time' => env('ARGON_TIME', 4),
        'verify' => env('HASH_VERIFY', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rehash On Login
    |--------------------------------------------------------------------------
    |
    | Setting this option to true will tell Laravel to automatically rehash
    | the user's password during login if the configured work factor for
    | the algorithm has changed, allowing graceful upgrades of hashes.
    |
    */

    'rehash_on_login' => true,

    /*
    |--------------------------------------------------------------------------
    | Dummy Password Hash
    |--------------------------------------------------------------------------
    |
    | Hash ficticio utilizado durante tentativas de autenticacao
    | com contas inexistentes.
    |
    | Seu objetivo e reduzir diferencas no custo computacional
    | entre tentativas de login com usuarios existentes e inexistentes,
    | dificultando a enumeracao de usuarios por ataques de temporizacao.
    |
    | Este hash nao pertence a nenhum usuario e nunca deve permitir
    | uma autenticacao bem-sucedida.
    |
    | O algoritmo e o custo computacional devem acompanhar
    | a configuracao de hashing da aplicacao.
    |
    */

    'dummy_hash' => env(
        'AUTH_DUMMY_HASH',
        '$2y$12$3EwBaehb/HvIP2N/vOxoo.tq/TqvHy7t6CtEu.CWL3ZpNgXjETqj.'
    ),

];
