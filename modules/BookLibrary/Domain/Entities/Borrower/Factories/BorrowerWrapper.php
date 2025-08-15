<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\Factories;

use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;

/**
 * Обёртка для создания арендатора
 *
 * @internal
 */
final class BorrowerWrapper extends Borrower
{
    public function __construct(
        protected(set) BorrowerId $id,
        protected(set) UserId $userId,
        protected(set) BorrowDate $borrowedAt,
        protected(set) BorrowDate $borrowUntil,
    ) {
        parent::__construct(
            id: $id,
            userId: $userId,
            borrowedAt: $borrowedAt,
            borrowUntil: $borrowUntil,
        );
    }
}
