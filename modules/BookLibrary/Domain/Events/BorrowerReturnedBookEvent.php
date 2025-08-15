<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Events;

use Dclouds\Ddd\Aggregate\AbstractEvent;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;

/**
 * Событие возврата книги арендатором
 */
final class BorrowerReturnedBookEvent extends AbstractEvent
{
    public function __construct(
        public readonly BorrowerId $borrowerId,
    ) {
        //
    }
}
