<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Database\Transaction;

use Illuminate\Support\Facades\DB;
use Modules\BookLibrary\Application\Database\Transaction\BookLibraryTransactionInterface;

/**
 * Реализация транзакции модуля BookLibrary
 */
final class BookLibraryTransaction implements BookLibraryTransactionInterface
{
    public function begin(): void
    {
        DB::connection(Connection::NAME)->beginTransaction();
    }

    public function commit(): void
    {
        DB::connection(Connection::NAME)->commit();
    }

    public function rollback(): void
    {
        DB::connection(Connection::NAME)->rollBack();
    }
}
