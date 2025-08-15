<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Events;

use Dclouds\Ddd\Aggregate\AbstractEvent;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;

/**
 * Событие изменения даты возврата книги
 */
final class BookBorrowDateChangedEvent extends AbstractEvent
{
    public function __construct(
        public readonly BorrowerId $borrowerId,
        public readonly BorrowDate $borrowUntil,
    ) {
        //
    }
}
