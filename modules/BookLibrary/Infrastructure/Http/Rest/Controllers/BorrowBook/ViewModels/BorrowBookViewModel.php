<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\ViewModels;

use Modules\BookLibrary\Domain\Book;

/**
 * Модель представления для аренды книги
 */
final readonly class BorrowBookViewModel
{
    public function __construct(
        public string $message,
        public array $data,
    ) {
        //
    }

    /**
     * Создать модель представления для аренды книги
     */
    public static function fromModel(Book $book): self
    {
        return new self(
            message: 'Книга успешно взята в аренду',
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
