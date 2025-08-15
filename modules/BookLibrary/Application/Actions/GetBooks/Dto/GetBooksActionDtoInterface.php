<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\GetBooks\Dto;

/**
 * Интерфейс DTO для Action получения книг
 */
interface GetBooksActionDtoInterface
{
    /**
     * Идентификатор книги
     */
    public int $page {get;}

    /**
     * Количество книг на странице
     */
    public int $perPage {get;}
}
