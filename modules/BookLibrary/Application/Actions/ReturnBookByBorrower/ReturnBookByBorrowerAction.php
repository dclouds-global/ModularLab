<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\ReturnBookByBorrower;

use Modules\BookLibrary\Application\Actions\ReturnBookByBorrower\Dto\ReturnBookByBorrowerActionDtoInterface;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Domain\Book;
use Modules\BookLibrary\Domain\Events\BorrowerReturnedBookEvent;
use Throwable;

/**
 * Action возврата книги арендатором
 */
final readonly class ReturnBookByBorrowerAction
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
    public function run(ReturnBookByBorrowerActionDtoInterface $dto): Book
    {
        $transaction = $this->transactionFactory->new();
        $transaction->begin();

        try {
            $book = $this->repository->findById($dto->bookId);

            $borrower = $book->borrowers->findByUserId($dto->userId);

            $book->apply(new BorrowerReturnedBookEvent(
                borrowerId: $borrower->id,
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
