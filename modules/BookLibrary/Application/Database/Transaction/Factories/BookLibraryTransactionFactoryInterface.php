<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Database\Transaction\Factories;

use Modules\BookLibrary\Application\Database\Transaction\BookLibraryTransactionInterface;

/**
 * Интерфейс фабрики транзакций модуля BookLibrary
 */
interface BookLibraryTransactionFactoryInterface
{
    /**
     * Создать новую транзакцию
     */
    public function new(): BookLibraryTransactionInterface;
}
