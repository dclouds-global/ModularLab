<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\ViewModels;

use Modules\BookLibrary\Domain\Book;

/**
 * Модель представления для изменения даты возврата книги
 */
final readonly class ChangeBorrowDateViewModel
{
    public function __construct(
        public string $message,
        public array $data,
    ) {
        //
    }

    /**
     * Создать модель представления для изменения даты возврата книги
     */
    public static function fromModel(Book $book): self
    {
        return new self(
            message: 'Дата возврата книги успешно изменена',
            data: [
                'id' => $book->id->asString(),
                'title' => $book->title->asString(),
                'isbn' => $book->isbn->asString(),
                'total_copies' => $book->bookCopies->asInteger(),
                'status' => $book->status->value,
            ],
        );
    }

    /**
     * Преобразовать в массив для json ответа
     */
    public function toArray(): array
    {
        return [
            'message' => $this->message,
            'data' => $this->data,
        ];
    }
}
