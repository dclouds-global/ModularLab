<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Collections\Borrower\Exceptions;

use DomainException;

/**
 * Исключение для случая, когда арендатор не найден
 */
final class BorrowerNotFoundException extends DomainException
{
}
