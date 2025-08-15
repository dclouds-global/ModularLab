<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\ValueObjects\ISBN\Exceptions;

use DomainException;

/**
 * Исключение для невалидного ISBN
 */
final class InvalidISBNException extends DomainException
{
    //
}
