<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Repositories\Projection\ViewModels;

use Carbon\CarbonInterface;
use Modules\BookLibrary\Application\Repositories\Projection\ViewModels\BookViewModelInterface;
use Modules\BookLibrary\Domain\Enums\BookStatus;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Модель представления книги
 */
final readonly class BookGetViewModel implements BookViewModelInterface
{
    public function __construct(
        public BookId $id,
        public BookTitle $title,
        public ISBN $isbn,
        public BookCopies $bookCopies,
        public BookStatus $status,
        public string $createdBy,
        public string $updatedBy,
        public CarbonInterface $createdAt,
        public CarbonInterface $updatedAt,
    ) {
        //
    }
}
