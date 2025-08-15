<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\GetBooks;

use Modules\BookLibrary\Application\Actions\GetBooks\Dto\GetBooksActionDtoInterface;
use Modules\BookLibrary\Application\Repositories\Projection\BookProjectionRepositoryInterface;
use Modules\BookLibrary\Application\Repositories\Projection\Paginators\BookPaginator;

/**
 * Action получения книг
 */
final readonly class GetBooksAction
{
    public function __construct(
        private BookProjectionRepositoryInterface $repository,
    ) {
        //
    }

    /**
     * Выполнить действие получения книг
     */
    public function run(GetBooksActionDtoInterface $dto): BookPaginator
    {
        return $this->repository->getPaginatedBooks($dto->page, $dto->perPage);
    }
}
