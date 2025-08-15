<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Database\Transaction;

/**
 * Интерфейс транзакции модуля BookLibrary
 */
interface BookLibraryTransactionInterface
{
    /**
     * Начать транзакцию
     */
    public function begin(): void;

    /**
     * Зафиксировать транзакцию
     */
    public function commit(): void;

    /**
     * Откатить транзакцию
     */
    public function rollback(): void;
}
