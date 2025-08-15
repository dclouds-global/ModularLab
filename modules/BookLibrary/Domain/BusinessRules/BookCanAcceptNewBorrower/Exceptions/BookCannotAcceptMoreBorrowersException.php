<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookCanAcceptNewBorrower\Exceptions;

use DomainException;

/**
 * Исключение для случая, когда книга не может принять нового арендатора
 */
final class BookCannotAcceptMoreBorrowersException extends DomainException
{
}
