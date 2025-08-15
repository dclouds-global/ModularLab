<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Repositories\Event;

use Dclouds\Ddd\Contracts\Aggregate\DomainEventInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Application\Repositories\Event\Exceptions\BookNotFoundException;
use Modules\BookLibrary\Application\Repositories\Event\Exceptions\UnexpectedErrorEventBookRepositoryException;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Events\BookCreatedEvent;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;
use Override;
use Throwable;

/**
 * Реализация репозитория событий книг
 */
final readonly class BookEventQueryBuilderRepository implements BookEventRepositoryInterface
{
    #[Override]
    public function getById(BookId $id): ?Book
    {
        try {
            $events = $this->query()
                ->table('events')
                ->where('aggregate_id', $id->asString())
                ->orderBy('id')
                ->get();
        } catch (Throwable $e) {
            throw new UnexpectedErrorEventBookRepositoryException(
                message: 'Ошибка при получении книги',
                previous: $e,
            );
        }

        if ($events->isEmpty()) {
            return null;
        }

        return $this->restoreBook($events);
    }

    #[Override]
    public function findById(BookId $id): Book
    {
        try {
            $events = $this->query()
                ->table('events')
                ->where('aggregate_id', $id->asString())
                ->orderBy('id')
                ->get();
        } catch (Throwable $e) {
            throw new UnexpectedErrorEventBookRepositoryException(
                message: 'Ошибка при получении книги',
                previous: $e,
            );
        }

        if ($events->isEmpty()) {
            throw new BookNotFoundException('Книга не найдена');
        }

        return $this->restoreBook($events);
    }

    #[Override]
    public function insert(Book $book): void
    {
        $book->version++;

        $events = $book->releaseDomainEvents();

        $cloneBook = clone $book;

        // тут мы очищаем интеграционные события, чтобы их не сериализовать
        $cloneBook->releaseIntegrationEvents();

        try {
            foreach ($events as $event) {
                $this->saveEvent($cloneBook, $event);
            }

            $this->createBook($book);

            $this->createAggregateVersion($book);
        } catch (Throwable $e) {
            throw new UnexpectedErrorEventBookRepositoryException(
                message: 'Ошибка при сохранении события',
                previous: $e,
            );
        }
    }

    #[Override]
    public function update(Book $book): void
    {
        $book->version = $this->getNewVersion($book->id);

        $events = $book->releaseDomainEvents();

        try {
            foreach ($events as $event) {
                $this->saveEvent($book, $event);
            }

            $this->updateBook($book);

            $this->updateAggregateVersion($book);
        } catch (Throwable $e) {
            throw new UnexpectedErrorEventBookRepositoryException(
                message: 'Ошибка при сохранении события',
                previous: $e,
            );
        }
    }

    /**
     * Получить новую версию агрегата
     */
    private function getNewVersion(BookId $aggregateId): int
    {
        return $this->query()
        ->table('versions')
            ->where('aggregate_id', $aggregateId->asString())
            ->max('aggregate_version') + 1;
    }

    /**
     * Восстановить агрегат из событий
     *
     * @param Collection<int, object> $records События
     */
    private function restoreBook(Collection $records): Book
    {
        $events = $records->map(fn (object $record) => unserialize(base64_decode($record->body)));

        $book = $events->filter(fn (object $event) => $event instanceof Book)->first();

        if ($book === null) {
            throw new UnexpectedErrorEventBookRepositoryException(
                message: 'Не корректно настроен репозиторий событий',
            );
        }

        $events
            ->filter(fn (object $event) => $event instanceof DomainEventInterface)
            ->each(fn (DomainEventInterface $event) => $book->apply($event));

        return $book;
    }

    /**
     * Сохранить событие
     */
    private function saveEvent(Book $book, DomainEventInterface $event): void
    {
        $payload = (array) $event;
        unset($payload['aggregateId']);
        unset($payload['eventId']);
        unset($payload['eventType']);
        unset($payload['eventVersion']);
        unset($payload['aggregateVersion']); /** @phpstan-ignore-line */

        $time = now();

        $createdEvent = $event instanceof BookCreatedEvent;

        $this->query()
            ->table('events')->insert([
                'id' => $event->eventId->asString(),
                'type' => $event->eventType,
                'version' => $event->eventVersion,
                'aggregate_id' => $book->id->asString(),
                'aggregate_version' => $book->version,
                'payload' => json_encode($payload),
                'body' => base64_encode(serialize($createdEvent ? $book : $event)),
                'is_canceled' => false,
                'is_historical' => true,
                'user_id' => Auth::id(),
                'created_at' => $time,
                'updated_at' => $time,
            ]);
    }

    /**
     * Создать запись о проверке СОБ
     */
    private function createBook(Book $book): void
    {
        $time = now();

        $userId = Auth::id();

        $this->query()
            ->table('books')->insert([
                'id' => $book->id->asString(),
                'title' => $book->title->asString(),
                'isbn' => $book->isbn->asString(),
                'total_copies' => $book->bookCopies->asInteger(),
                'status' => $book->status->value,
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
    }

    /**
     * Обновить запись о книге
     */
    private function updateBook(Book $book): void
    {
        $this->query()
            ->table('books')
            ->where('id', $book->id->asString())
            ->update([
                'title' => $book->title->asString(),
                'isbn' => $book->isbn->asString(),
                'total_copies' => $book->bookCopies->asInteger(),
                'status' => $book->status->value,
                'updated_by' => Auth::id(),
                'updated_at' => now(),
            ]);
    }

    /**
     * Создать версию агрегата
     */
    private function createAggregateVersion(Book $book): void
    {
        $this->query()
            ->table('versions')->insert([
                'aggregate_id' => $book->id->asString(),
                'aggregate_version' => $book->version,
            ]);
    }

    /**
     * Обновить версию агрегата
     */
    private function updateAggregateVersion(Book $book): void
    {
        $this->query()
            ->table('versions')
            ->where('aggregate_id', $book->id->asString())
            ->update([
                'aggregate_version' => $book->version,
            ]);
    }


    private function query()
    {
        return DB::connection(Connection::NAME);
    }
}
