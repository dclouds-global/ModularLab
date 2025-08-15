<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Factories;

use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Factories\Dto\CreateBookDtoInterface;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * Обёртка для создания книги, которая еще не сохранена в хранилище
 *
 * @internal
 */
final class BookCreateWrapper extends Book
{
    public function __construct(CreateBookDtoInterface $dto)
    {
        parent::__construct(
            id: BookId::generate(),
            title: $dto->title,
            isbn: $dto->isbn,
            bookCopies: $dto->bookCopies,
            borrowersData: []
        );
    }
}
