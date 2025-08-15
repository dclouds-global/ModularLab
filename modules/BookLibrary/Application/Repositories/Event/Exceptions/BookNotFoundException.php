<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Repositories\Event\Exceptions;

use LogicException;

/**
 * Исключение при отсутствии книги
 */
final class BookNotFoundException extends LogicException
{
    //
}
