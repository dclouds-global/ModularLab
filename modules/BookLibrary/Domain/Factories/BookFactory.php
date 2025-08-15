<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Factories;

use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Factories\Dto\CreateBookDtoInterface;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Фабрика для создания агрегатов книги
 */
final readonly class BookFactory
{
    /**
     * Создает агрегат книги
     *
     * @param CreateBookDtoInterface $dto
     * @return Book
     */
    public function create(CreateBookDtoInterface $dto): Book
    {
        return new BookCreateWrapper($dto);
    }

    /**
     * Восстанавливает из репозитория существующий агрегат книги
     */
    public function restore(
        BookId $id,
        BookTitle $title,
        ISBN $isbn,
        BookCopies $bookCopies,
        array $borrowers
    ): Book {
        return new BookRestoreWrapper(
            id: $id,
            title: $title,
            isbn: $isbn,
            bookCopies: $bookCopies,
            borrowersData: $borrowers
        );
    }
}
