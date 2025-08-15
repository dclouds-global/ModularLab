<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\Dto;

use Modules\BookLibrary\Application\Actions\CreateBook\Dto\CreateBookActionDtoInterface;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * DTO для создания книги
 */
final readonly class CreateBookDto implements CreateBookActionDtoInterface
{
    public function __construct(
        public BookTitle $title,
        public ISBN $isbn,
        public BookCopies $bookCopies,
    ) {
        //
    }
}
