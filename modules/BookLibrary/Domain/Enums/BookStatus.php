<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Enums;

/**
 * Статус книги в библиотеке
 */
enum BookStatus: string
{
    case Available = 'available';
    case Borrowed = 'borrowed';
}
