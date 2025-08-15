<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\ValueObjects\BookId;

use Dclouds\Ddd\ValueObjects\Uuid\Uuid;

/**
 * Идентификатор книги
 */
final class BookId extends Uuid
{
    protected string $typeName = 'Идентификатор книги';
}
