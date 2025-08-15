<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Events;

use Dclouds\Ddd\Aggregate\AbstractEvent;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Событие создания книги
 */
final class BookCreatedEvent extends AbstractEvent
{
    public function __construct(
        public readonly BookTitle $title,
        public readonly ISBN $isbn,
        public readonly BookCopies $bookCopies,
    ) {
        //
    }
}
