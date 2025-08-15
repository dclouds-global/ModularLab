<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\ChangeBookBorrowDate;

use Modules\BookLibrary\Application\Actions\ChangeBookBorrowDate\Dto\ChangeBookBorrowDateActionDtoInterface;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Events\BookBorrowDateChangedEvent;
use Throwable;

/**
 * Action изменения даты возврата книги
 */
final readonly class ChangeBookBorrowDateAction
{
    public function __construct(
        private BookEventRepositoryInterface $repository,
        private BookLibraryTransactionFactoryInterface $transactionFactory,
        private BookLibraryEventDispatcherInterface $eventDispatcher,
    ) {
        //
    }

    /**
     * Выполнить действие возврата книги арендатором
     */
    public function run(ChangeBookBorrowDateActionDtoInterface $dto): Book
    {
        $transaction = $this->transactionFactory->new();
        $transaction->begin();

        try {
            $book = $this->repository->findById($dto->bookId);

            $borrower = $book->borrowers->findById($dto->borrowerId);

            $book->apply(new BookBorrowDateChangedEvent(
                borrowerId: $borrower->id,
                borrowUntil: $dto->borrowUntil,
            ));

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
