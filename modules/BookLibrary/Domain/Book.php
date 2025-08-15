<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain;

use Dclouds\Ddd\Aggregate\AbstractAggregateRoot;
use Modules\BookLibrary\Domain\BusinessRules\BookBorrowDatesShouldBeValid\BookBorrowDatesShouldBeValidRule;
use Modules\BookLibrary\Domain\BusinessRules\BookBorrowersMustNotExceedCopies\BookBorrowersMustNotExceedCopiesRule;
use Modules\BookLibrary\Domain\BusinessRules\BookCanAcceptNewBorrower\BookCanAcceptNewBorrowerRule;
use Modules\BookLibrary\Domain\Collections\Borrower\BorrowerCollection;
use Modules\BookLibrary\Domain\Collections\Borrower\BorrowerCollectionInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;
use Modules\BookLibrary\Domain\Enums\BookStatus;
use Modules\BookLibrary\Domain\Events\BookBorrowDateChangedEvent;
use Modules\BookLibrary\Domain\Events\BookBorrowedEvent;
use Modules\BookLibrary\Domain\Events\BookCreatedEvent;
use Modules\BookLibrary\Domain\Events\BorrowerReturnedBookEvent;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;
use Override;

/**
 * Агрегат книги
 */
abstract class Book extends AbstractAggregateRoot
{
    /**
     * Коллекция арендаторов книги
     */
    protected(set) BorrowerCollectionInterface $borrowers;

    /**
     * Статус книги
     */
    private(set) BookStatus $status {
        get => $this->borrowers->count() === $this->bookCopies->asInteger()
            ? BookStatus::Borrowed
            : BookStatus::Available;
        set(BookStatus $status) {
            $this->status = $status;
        }
    }

    /**
     * @param BookId $id идентификатор книги
     * @param BookTitle $title название книги
     * @param ISBN $isbn Книжный номер
     * @param BookCopies $bookCopies количество копий книги
     * @param list<Borrower> $borrowersData массив арендаторов
     */
    public function __construct(
        protected(set) BookId $id,
        protected(set) BookTitle $title,
        protected(set) ISBN $isbn,
        protected(set) BookCopies $bookCopies,
        protected array $borrowersData
    ) {
        $this->borrowers = new BorrowerCollection($this->borrowersData);

        $this->apply(new BookCreatedEvent(
            title: $this->title,
            isbn: $this->isbn,
            bookCopies: $this->bookCopies,
        ));
    }

    /**
     * Применяет событие создания книги
     */
    protected function applyBookCreatedEvent(BookCreatedEvent $event): void
    {
        // Состояние уже установлено в конструкторе
    }

    /**
     * Применяет событие добавления арендатора
     */
    protected function applyBookBorrowedEvent(BookBorrowedEvent $event): void
    {
        BookBorrowDatesShouldBeValidRule::check(
            borrowedAt: $event->borrower->borrowedAt,
            borrowUntil: $event->borrower->borrowUntil
        );

        BookCanAcceptNewBorrowerRule::check(
            borrowers: $this->borrowers,
            borrower: $event->borrower
        );

        $borrower = $event->borrower;

        $this->borrowers = new BorrowerCollection(array_merge($this->borrowers->getAll(), [$borrower]));
    }

    /**
     * Применяет событие возврата книги арендатором
     */
    protected function applyBorrowerReturnedBookEvent(BorrowerReturnedBookEvent $event): void
    {
        $this->borrowers = new BorrowerCollection(array_filter(
            $this->borrowers->getAll(),
            fn (Borrower $b) => !$b->id->isEqual($event->borrowerId)
        ));
    }

    /**
     * Применяет событие изменения даты возврата книги
     */
    protected function applyBookBorrowDateChangedEvent(BookBorrowDateChangedEvent $event): void
    {
        $borrower = $this->borrowers->findById($event->borrowerId);

        BookBorrowDatesShouldBeValidRule::check(
            borrowedAt: $borrower->borrowedAt,
            borrowUntil: $event->borrowUntil
        );

        $borrower->apply($event);
    }

    /**
     * Проверка бизнес-инвариантов
     */
    #[Override]
    protected function validate(): void
    {
        BookBorrowersMustNotExceedCopiesRule::check($this->bookCopies, $this->borrowers);
    }
}
