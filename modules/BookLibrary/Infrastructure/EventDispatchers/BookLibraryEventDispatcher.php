<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\EventDispatchers;

use Dclouds\Ddd\Contracts\Aggregate\AggregateRootInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Services\Outbox\BookLibraryOutboxServiceInterface;
use Throwable;

/**
 * Реализация диспетчера событий модуля BookLibrary
 */
final readonly class BookLibraryEventDispatcher implements BookLibraryEventDispatcherInterface
{
    public function __construct(
        private BookLibraryOutboxServiceInterface $outboxService,
    ) {
        //
    }

    public function dispatch(AggregateRootInterface $aggregate): void
    {
        // Получаем интеграционные события
        $events = $aggregate->releaseIntegrationEvents();

        $listeners = Event::getRawListeners();

        // Диспетчеризуем интеграционные события
        foreach ($events as $event) {
            if (isset($listeners[$event::class])) {
                foreach ($listeners[$event::class] as $listener) {
                    $this->outboxService->registerEvent($event, $listener);
                }

                try {
                    event($event);
                } catch (Throwable $e) {
                    // логировать ошибку или отправить в sentry
                    Log::error($e->getMessage());
                }
            }
        }
    }
}
