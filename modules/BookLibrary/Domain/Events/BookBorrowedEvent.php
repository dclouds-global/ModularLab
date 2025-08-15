<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Events;

use Dclouds\Ddd\Aggregate\AbstractEvent;
use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;

/**
 * Событие аренды книги
 */
final class BookBorrowedEvent extends AbstractEvent
{
    public function __construct(
        public readonly Borrower $borrower,
    ) {
        //
    }
}
