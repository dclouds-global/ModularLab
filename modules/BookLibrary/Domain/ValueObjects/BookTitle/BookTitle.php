<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\ValueObjects\BookTitle;

use Dclouds\Ddd\ValueObjects\Text\Text;

/**
 * Название книги
 */
final class BookTitle extends Text
{
    protected string $typeName = 'Название книги';

    protected ?int $min = 4;

    protected ?int $max = 255;
}
