<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookCanAcceptNewBorrower;

use Modules\BookLibrary\Domain\BusinessRules\BookCanAcceptNewBorrower\Exceptions\BookCannotAcceptMoreBorrowersException;
use Modules\BookLibrary\Domain\Collections\Borrower\BorrowerCollectionInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;

/**
 * Книга может принять нового арендатора только если пользователь еще не арендует эту книгу
 */
final class BookCanAcceptNewBorrowerRule
{
    public static function check(
        BorrowerCollectionInterface $borrowers,
        Borrower $borrower
    ): void {
        if ($borrowers->hasActiveBorrower($borrower)) {
            throw new BookCannotAcceptMoreBorrowersException(
                message: sprintf(
                    'Пользователь %s уже арендует эту книгу',
                    $borrower->userId->asString()
                )
            );
        }
    }
}
