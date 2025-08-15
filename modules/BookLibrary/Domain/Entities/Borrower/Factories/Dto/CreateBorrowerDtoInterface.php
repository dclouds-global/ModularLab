<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\Factories\Dto;

use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;

/**
 * Интерфейс DTO для создания арендатора
 */
interface CreateBorrowerDtoInterface
{
    public UserId $userId {get;}

    public BorrowDate $borrowedAt {get;}

    public BorrowDate $borrowUntil {get;}
}
