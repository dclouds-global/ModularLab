<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\BorrowBook;

use Modules\BookLibrary\Application\Actions\BorrowBook\Dto\BorrowBookActionDtoInterface;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Entities\Borrower\Factories\BorrowerFactory;
use Modules\BookLibrary\Domain\Events\BookBorrowedEvent;
use Throwable;

/**
 * Action аренды книги
 */
final readonly class BorrowBookAction
{
    public function __construct(
        private BookEventRepositoryInterface $repository,
        private BorrowerFactory $borrowerFactory,
        private BookLibraryTransactionFactoryInterface $transactionFactory,
        private BookLibraryEventDispatcherInterface $eventDispatcher,
    ) {
        //
    }

    /**
     * Выполнить действие аренды книги
     */
    public function run(BorrowBookActionDtoInterface $dto): Book
    {
        $borrower = $this->borrowerFactory->create($dto);

        $transaction = $this->transactionFactory->new();
        $transaction->begin();

        try {
            $book = $this->repository->findById($dto->bookId);

            $book->apply(new BookBorrowedEvent($borrower));

            $this->repository->update($book);

            $this->eventDispatcher->dispatch($book);

            $transaction->commit();
        } catch (Throwable $e) {
            $transaction->rollback();
            throw $e;
        }

        return $book;
    }
}
