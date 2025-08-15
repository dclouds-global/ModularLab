<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Listeners\BorrowerReturnedBookEvent;

use Dclouds\Ddd\Contracts\Outbox\OutboxServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;
use Modules\BookLibrary\Domain\Events\BorrowerReturnedBookEvent;
use Modules\BookLibrary\Infrastructure\Models\BorrowerModel;

/**
 * Слушатель события возврата книги арендатором для удаления арендатора из базы данных
 */
final class DeleteBorrowerFromDatebaseListener implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public int $tries = 2;

    public function __construct(
        private readonly OutboxServiceInterface $outboxService,
    ) {
        //
    }

    /**
     * Обработчик события возврата книги арендатором
     */
    public function handle(BorrowerReturnedBookEvent $event): void
    {
        $borrower = $event->borrowerId;

        BorrowerModel::query()
            ->where('id', $borrower->asString())
            ->delete();

        $this->outboxService->markAsSuccess($event, self::class);
    }
}
