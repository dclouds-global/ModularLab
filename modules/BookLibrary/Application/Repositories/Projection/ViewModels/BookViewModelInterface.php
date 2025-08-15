<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Repositories\Projection\ViewModels;

use Carbon\CarbonInterface;
use Modules\BookLibrary\Domain\Enums\BookStatus;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;

/**
 * Интерфейс модели представления книги
 */
interface BookViewModelInterface
{
    /**
     * Идентификатор книги
     */
    public BookId $id {get;}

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

    /**
     * Статус книги
     */
    public BookStatus $status {get;}

    /**
     * Идентификатор пользователя, который создал книгу
     */
    public string $createdBy {get;}

    /**
     * Идентификатор пользователя, который обновил книгу
     */
    public string $updatedBy {get;}

    /**
     * Дата создания
     */
    public CarbonInterface $createdAt {get;}

    /**
     * Дата обновления
     */
    public CarbonInterface $updatedAt {get;}
}
