<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Repositories\Projection\Paginators;

use Dclouds\Ddd\Paginators\Paginator;
use Modules\BookLibrary\Application\Repositories\Projection\ViewModels\BookViewModelInterface;

/**
 * Пагинатор книг
 *
 * @extends Paginator<BookViewModelInterface>
 */
final readonly class BookPaginator extends Paginator
{
    //
}
