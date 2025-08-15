<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\ViewModels;

use Modules\BookLibrary\Domain\Book;

/**
 * Модель представления книги
 */
final readonly class CreateBookViewModel
{
    public function __construct(
        public string $message,
        public array $data,
    ) {
        //
    }

    /**
     * Создать модель представления книги
     */
    public static function fromModel(Book $book): self
    {
        return new self(
            message: 'Запись успешно создана',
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
