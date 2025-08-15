<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Collections\Borrower\Exceptions;

use RuntimeException;

/**
 * Исключение дублирования арендатора
 */
final class DuplicateBorrowerException extends RuntimeException
{
    //
}
