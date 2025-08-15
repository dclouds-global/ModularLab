<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Collections\Borrower;

use Modules\BookLibrary\Domain\Collections\Borrower\Exceptions\BorrowerNotFoundException;
use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;

/**
 * Интерфейс коллекции арендаторов
 */
interface BorrowerCollectionInterface
{
    /**
     * Найти арендатора по ID
     *
     * @throws BorrowerNotFoundException
     */
    public function findById(BorrowerId $id): Borrower;

    /**
     * Найти арендатора по ID пользователя
     *
     * @throws BorrowerNotFoundException
     */
    public function findByUserId(UserId $userId): Borrower;

    /**
     * Получить всех арендаторов
     *
     * @return list<Borrower>
     */
    public function getAll(): array;

    /**
     * Получить количество арендаторов
     */
    public function count(): int;

    /**
     * Проверить, есть ли активный арендатор у пользователя
     */
    public function hasActiveBorrower(Borrower $borrower): bool;
}
