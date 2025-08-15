<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Listeners\BookBorrowEvent;

use Dclouds\Ddd\Contracts\Outbox\OutboxServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;
use Modules\BookLibrary\Domain\Events\BookBorrowedEvent;
use Modules\BookLibrary\Infrastructure\Models\BorrowerModel;

/**
 * Слушатель события аренды книги для сохранения арендатора в базу данных
 */
final class InsertBorrowerToDatebaseListener implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public int $tries = 2;

    public function __construct(
        private readonly OutboxServiceInterface $outboxService,
    ) {
        //
    }


    /**
     * Обработчик события аренды книги
     */
    public function handle(BookBorrowedEvent $event): void
    {
        $borrower = $event->borrower;

        $borrowerModel = new BorrowerModel();
        $borrowerModel->id = $borrower->id->asString();
        $borrowerModel->user_id = $borrower->userId->asString();
        $borrowerModel->book_id = $event->aggregateId->asString();
        $borrowerModel->borrowed_at = $borrower->borrowedAt->asString();
        $borrowerModel->returned_until = $borrower->borrowUntil->asString();
        $borrowerModel->save();

        $this->outboxService->markAsSuccess($event, self::class);
    }
}
