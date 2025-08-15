<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookBorrowDatesShouldBeValid;

use Modules\BookLibrary\Domain\BusinessRules\BookBorrowDatesShouldBeValid\Exceptions\BookBorrowDatesShouldBeValidException;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;

/**
 * Даты аренды должны быть валидными
 */
final class BookBorrowDatesShouldBeValidRule
{
    /**
     * Проверить бизнес-правило
     */
    public static function check(BorrowDate $borrowedAt, BorrowDate $borrowUntil): void
    {
        if ($borrowedAt->gt($borrowUntil->asDateTime())) {
            throw new BookBorrowDatesShouldBeValidException(
                message: 'Дата аренды не может быть больше даты возврата'
            );
        }
    }
}
