<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookBorrowersMustNotExceedCopies;

use Modules\BookLibrary\Domain\BusinessRules\BookBorrowersMustNotExceedCopies\Exceptions\BookExceedsCopiesException;
use Modules\BookLibrary\Domain\Collections\Borrower\BorrowerCollectionInterface;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;

/**
 * Количество арендаторов не должно превышать количество копий книги
 */
final class BookBorrowersMustNotExceedCopiesRule
{
    public static function check(
        BookCopies $bookCopies,
        BorrowerCollectionInterface $borrowers
    ): void {
        if ($borrowers->count() > $bookCopies->asInteger()) {
            throw new BookExceedsCopiesException(
                message: sprintf(
                    'Количество активных арендаторов (%d) превышает количество копий (%d)',
                    $borrowers->count(),
                    $bookCopies->asInteger()
                )
            );
        }
    }
}
