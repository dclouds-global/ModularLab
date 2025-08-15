<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\ViewModels;

use Modules\BookLibrary\Application\Repositories\Projection\Paginators\BookPaginator;
use Modules\BookLibrary\Application\Repositories\Projection\ViewModels\BookViewModelInterface;

/**
 * Модель представления для получения списка книг
 */
final readonly class GetBooksViewModel
{
    public function __construct(
        public string $message,
        public array $data,
    ) {
        //
    }

    /**
     * Создать модель представления для получения списка книг
     */
    public static function fromPaginator(BookPaginator $paginator): self
    {
        return new self(
            message: 'Список книг успешно получен',
            data: [
                'items' => array_map(function (BookViewModelInterface $book) {
                    return [
                        'id' => $book->id->asString(),
                        'title' => $book->title->asString(),
                        'isbn' => $book->isbn->asString(),
                        'total_copies' => $book->bookCopies->asInteger(),
                        'status' => $book->status->value,
                        'created_by' => $book->createdBy,
                        'updated_by' => $book->updatedBy,
                        'created_at' => $book->createdAt->toDateTimeString(),
                        'updated_at' => $book->updatedAt->toDateTimeString(),
                    ];
                }, $paginator->items),
                'pagination' => [
                    'current_page' => $paginator->pageInfo->page,
                    'per_page' => $paginator->pageInfo->perPage,
                    'total' => $paginator->pageInfo->totalItems,
                    'last_page' => $paginator->pageInfo->totalPages,
                    'has_next_page' => $paginator->pageInfo->hasNextPage,
                    'has_previous_page' => $paginator->pageInfo->hasPreviousPage,
                ],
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
