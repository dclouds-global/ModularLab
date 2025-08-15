<?php

declare(strict_types=1);

use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;

return [
    'database' => [
        'connections' => [
            Connection::NAME => [
                'driver' => 'pgsql',
                'url' => env('DATABASE_URL'),
                'host' => env('BOOK_LIBRARY_DB_HOST', '127.0.0.1'),
                'port' => env('BOOK_LIBRARY_DB_PORT', '5432'),
                'database' => env('BOOK_LIBRARY_DB_DATABASE', 'book_library'),
                'username' => env('BOOK_LIBRARY_DB_USERNAME', 'postgres'),
                'password' => env('BOOK_LIBRARY_DB_PASSWORD', ''),
                'charset' => 'utf8',
                'prefix' => '',
                'prefix_indexes' => true,
                'search_path' => 'public',
                'sslmode' => 'prefer',
            ],
        ],
    ],
    'auth' => [
        'guard' => env('BOOK_LIBRARY_AUTH_GUARD', 'jwt'),
    ],
];
