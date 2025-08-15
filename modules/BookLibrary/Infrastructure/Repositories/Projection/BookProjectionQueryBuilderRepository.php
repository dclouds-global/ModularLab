<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Repositories\Projection;

use Dclouds\Ddd\Paginators\PageInfo;
use Illuminate\Support\Carbon;
use Modules\BookLibrary\Application\Repositories\Projection\BookProjectionRepositoryInterface;
use Modules\BookLibrary\Application\Repositories\Projection\Exceptions\UnexpectedErrorProjectionBookRepositoryException;
use Modules\BookLibrary\Application\Repositories\Projection\Paginators\BookPaginator;
use Modules\BookLibrary\Domain\Enums\BookStatus;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;
use Modules\BookLibrary\Infrastructure\Models\BookModel;
use Modules\BookLibrary\Infrastructure\Repositories\Projection\ViewModels\BookGetViewModel;

/**
 * Реализация репозитория проекции книг
 */
final readonly class BookProjectionQueryBuilderRepository implements BookProjectionRepositoryInterface
{
    public function getPaginatedBooks(int $page, int $perPage): BookPaginator
    {
        try {
            $books = BookModel::query()
                ->orderByDesc('created_at')
                ->paginate(perPage: $perPage, page: $page);

            $viewModels = [];
            foreach ($books as $book) {
                $viewModels[] = new BookGetViewModel(
                    id: new BookId($book->id),
                    title: new BookTitle($book->title),
                    isbn: new ISBN($book->isbn),
                    bookCopies: new BookCopies($book->book_copies),
                    status: BookStatus::from($book->status),
                    createdBy: $book->created_by,
                    updatedBy: $book->updated_by,
                    createdAt: Carbon::parse($book->created_at),
                    updatedAt: Carbon::parse($book->updated_at),
                );
            }

            $pageInfo = new PageInfo(
                totalItems: $books->total(),
                page: $books->currentPage(),
                perPage: $books->perPage()
            );

            return new BookPaginator(
                items: $viewModels,
                pageInfo: $pageInfo
            );
        } catch (\Exception $e) {
            throw new UnexpectedErrorProjectionBookRepositoryException(
                'Ошибка при получении списка книг',
                previous: $e
            );
        }
    }
}
