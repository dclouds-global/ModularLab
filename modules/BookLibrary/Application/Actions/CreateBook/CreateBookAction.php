<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\CreateBook;

use Modules\BookLibrary\Application\Actions\CreateBook\Dto\CreateBookActionDtoInterface;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Factories\BookFactory;
use Throwable;

/**
 * Action создания книги
 */
final readonly class CreateBookAction
{
    public function __construct(
        private BookFactory $bookFactory,
        private BookEventRepositoryInterface $repository,
        private BookLibraryTransactionFactoryInterface $transactionFactory,
        private BookLibraryEventDispatcherInterface $eventDispatcher,
    ) {
        //
    }

    /**
     * Выполнить действие создания книги
     */
    public function run(CreateBookActionDtoInterface $dto): Book
    {
        $book = $this->bookFactory->create($dto);

        $transaction = $this->transactionFactory->new();
        $transaction->begin();

        try {
            $this->repository->insert($book);

            $this->eventDispatcher->dispatch($book);

            $transaction->commit();
        } catch (Throwable $e) {
            $transaction->rollback();

            throw $e;
        }

        return $book;
    }
}
