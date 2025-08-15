<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Repositories\Event;

use Modules\BookLibrary\Application\Repositories\Event\Exceptions\BookNotFoundException;
use Modules\BookLibrary\Application\Repositories\Event\Exceptions\UnexpectedErrorEventBookRepositoryException;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * Интерфейс репозитория событий книг
 */
interface BookEventRepositoryInterface
{
    /**
     * Получить книгу по идентификатору
     *
     * @param BookId $id Идентификатор книги
     * @return Book|null Результат выборки
     *
     * @throws UnexpectedErrorEventBookRepositoryException
     */
    public function getById(BookId $id): ?Book;

    /**
     * Найти книгу по идентификатору
     *
     * @param BookId $id Идентификатор книги
     * @return Book Результат выборки
     *
     * @throws BookNotFoundException
     * @throws UnexpectedErrorEventBookRepositoryException
     */
    public function findById(BookId $id): Book;

    /**
     * Сохранить новую книгу
     *
     * @param Book $book Книга
     *
     * @throws UnexpectedErrorEventBookRepositoryException
     */
    public function insert(Book $book): void;

    /**
     * Обновить существующую книгу
     *
     * @param Book $book Книга
     *
     * @throws UnexpectedErrorEventBookRepositoryException
     */
    public function update(Book $book): void;
}
