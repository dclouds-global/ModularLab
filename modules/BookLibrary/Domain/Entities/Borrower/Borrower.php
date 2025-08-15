<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower;

use Dclouds\Ddd\Entity\AbstractEntity;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\Events\BookBorrowDateChangedEvent;

/**
 * Сущность арендатора книги
 */
abstract class Borrower extends AbstractEntity
{
    protected string $aggregateClass = Book::class;

    public function __construct(
        protected(set) BorrowerId $id,
        protected(set) UserId $userId,
        protected(set) BorrowDate $borrowedAt,
        protected(set) BorrowDate $borrowUntil,
    ) {
        //
    }

    /**
     * Применяет событие изменения даты возврата книги
     */
    protected function applyBookBorrowDateChangedEvent(BookBorrowDateChangedEvent $event): void
    {
        $this->borrowUntil = $event->borrowUntil;
    }
}
