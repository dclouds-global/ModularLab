<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Factories\Dto;

use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Интерфейс DTO для создания книги
 */
interface CreateBookDtoInterface
{
    /**
     * Название книги
     */
    public BookTitle $title {get;}

    /**
     * ISBN книги
     */
    public ISBN $isbn {get;}

    /**
     * Количество копий
     */
    public BookCopies $bookCopies {get;}
}
