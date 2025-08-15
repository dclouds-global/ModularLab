<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\Exceptions;

use DomainException;

/**
 * Исключение невалидной даты аренды
 */
final class InvalidBorrowDateException extends DomainException
{
    //
}
