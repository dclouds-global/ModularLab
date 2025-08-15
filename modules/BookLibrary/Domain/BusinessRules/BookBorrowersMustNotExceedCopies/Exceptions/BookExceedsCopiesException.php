<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\BusinessRules\BookBorrowersMustNotExceedCopies\Exceptions;

use DomainException;

/**
 * Исключение для случая, когда количество арендаторов превышает количество копий
 */
final class BookExceedsCopiesException extends DomainException
{
    //
}
