<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Database\Transaction\Factories;

use Modules\BookLibrary\Application\Database\Transaction\BookLibraryTransactionInterface;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Infrastructure\Database\Transaction\BookLibraryTransaction;

/**
 * Фабрика транзакций модуля BookLibrary
 */
final class BookLibraryTransactionFactory implements BookLibraryTransactionFactoryInterface
{
    public function new(): BookLibraryTransactionInterface
    {
        return new BookLibraryTransaction();
    }
}
