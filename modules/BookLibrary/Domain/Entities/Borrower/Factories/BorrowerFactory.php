<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\Factories;

use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;
use Modules\BookLibrary\Domain\Entities\Borrower\Factories\Dto\CreateBorrowerDtoInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;

/**
 * Фабрика для создания арендатора
 */
final class BorrowerFactory
{
    /**
     * Создает арендатора
     *
     * @param CreateBorrowerDtoInterface $dto
     * @return Borrower
     */
    public function create(CreateBorrowerDtoInterface $dto): Borrower
    {
        return new BorrowerWrapper(
            id: BorrowerId::generate(),
            userId: $dto->userId,
            borrowedAt: $dto->borrowedAt,
            borrowUntil: $dto->borrowUntil,
        );
    }

    /**
     * Восстанавливает из репозитория существующий арендатор
     */
    public function restore(
        BorrowerId $id,
        UserId $userId,
        BorrowDate $borrowedAt,
        BorrowDate $borrowUntil,
    ): Borrower {
        return new BorrowerWrapper(
            id: $id,
            userId: $userId,
            borrowedAt: $borrowedAt,
            borrowUntil: $borrowUntil,
        );
    }
}
