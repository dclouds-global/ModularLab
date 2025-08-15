<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Repositories\Projection;

use Modules\BookLibrary\Application\Repositories\Projection\Exceptions\UnexpectedErrorProjectionBookRepositoryException;
use Modules\BookLibrary\Application\Repositories\Projection\Paginators\BookPaginator;

/**
 * Интерфейс репозитория проецирования книг
 */
interface BookProjectionRepositoryInterface
{
    /**
     * Получить книги с пагинацией
     *
     * @param int $page Номер страницы
     * @param int $perPage Количество книг на странице
     * @return BookPaginator Резльтат выборки
     * @throws UnexpectedErrorProjectionBookRepositoryException
     */
    public function getPaginatedBooks(int $page, int $perPage): BookPaginator;
}
