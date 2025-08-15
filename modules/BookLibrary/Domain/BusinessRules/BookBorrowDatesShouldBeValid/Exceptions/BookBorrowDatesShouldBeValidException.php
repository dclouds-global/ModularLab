<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookBorrowDatesShouldBeValid\Exceptions;

use DomainException;

/**
 * Исключение для случая, когда даты аренды не валидны
 */
final class BookBorrowDatesShouldBeValidException extends DomainException
{
}
