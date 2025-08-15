<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Factories;

use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Collections\Borrower\BorrowerCollection;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Обёртка для восстановления книги из хранилища
 *
 * @internal
 */
final class BookRestoreWrapper extends Book
{
    public function __construct(
        protected(set) BookId $id,
        protected(set) BookTitle $title,
        protected(set) ISBN $isbn,
        protected(set) BookCopies $bookCopies,
        protected(set) array $borrowersData,
    ) {
        $this->borrowers = new BorrowerCollection($this->borrowersData);
    }
}
