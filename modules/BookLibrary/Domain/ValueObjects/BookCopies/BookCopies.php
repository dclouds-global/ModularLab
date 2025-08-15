<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\ValueObjects\BookCopies;

use Dclouds\Ddd\ValueObjects\Integer\Integer;

/**
 * Количество копий книги
 */
final class BookCopies extends Integer
{
    protected string $typeName = 'Количество копий книги';

    protected ?int $min = 1;
}
