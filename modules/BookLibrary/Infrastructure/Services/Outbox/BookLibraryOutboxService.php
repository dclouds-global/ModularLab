<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Services\Outbox;

use Carbon\Carbon;
use Dclouds\Ddd\Contracts\Aggregate\IntegrationEventInterface;
use Dclouds\Ddd\Outbox\Enums\OutboxStatusEnum;
use Dclouds\Ddd\Outbox\Exceptions\OutboxException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Modules\BookLibrary\Application\Services\Outbox\BookLibraryOutboxServiceInterface;
use Modules\BookLibrary\Infrastructure\Models\OutboxModel;
use Throwable;

final readonly class BookLibraryOutboxService implements BookLibraryOutboxServiceInterface
{
    public function registerEvent(IntegrationEventInterface $event, string $producer): void
    {
        try {
            $outbox = new OutboxModel();

            $outbox->eventId = $event->eventId->asString();
            $outbox->eventType = $event->eventType;
            $outbox->eventBody = base64_encode(serialize($event));
            $outbox->producer = $producer;
            $outbox->status = OutboxStatusEnum::Pending;

            $outbox->save();
        } catch (Throwable $e) {
            throw new OutboxException(
                message: sprintf('Ошибка создания записи в Outbox для события %s', $event->eventType),
                previous: $e
            );
        }
    }

    public function processEvent(IntegrationEventInterface $event, string $producer): void
    {
        try {
            OutboxModel::whereEventId($event->eventId->asString())
                ->whereProducer($producer)
                ->update([
                    'status' => OutboxStatusEnum::InProgress,
                    'tries_count' => DB::raw('tries_count + 1'),
                ]);
        } catch (Throwable $e) {
            throw new OutboxException(
                message: sprintf('Ошибка перевода события %s в статус в обработке', $event->eventType),
                previous: $e
            );
        }
    }

    public function markAsSuccess(IntegrationEventInterface $event, string $producer): void
    {
        try {
            OutboxModel::whereEventId($event->eventId->asString())
                ->whereProducer($producer)
                ->update(['status' => OutboxStatusEnum::Success, 'tries_count' => 0]);
        } catch (Throwable $e) {
            throw new OutboxException(
                message: sprintf('Ошибка перевода события %s в статус успешно', $event->eventType),
                previous: $e
            );
        }
    }

    public function markAsFailed(IntegrationEventInterface $event, string $producer): void
    {
        try {
            OutboxModel::whereEventId($event->eventId->asString())
                ->whereProducer($producer)
                ->increment('tries_count', 1, ['status' => OutboxStatusEnum::Failed]);
        } catch (Throwable $e) {
            throw new OutboxException(
                message: sprintf('Ошибка перевода события %s в статус провалено', $event->eventType),
                previous: $e
            );
        }
    }

    public function removeOldSuccessEvents(int $timestamp): void
    {
        try {
            OutboxModel::whereStatus(OutboxStatusEnum::Success)
                ->where('created_at', '<=', Carbon::createFromTimestamp($timestamp))
                ->delete();
        } catch (Throwable $e) {
            throw new OutboxException(
                message: 'Ошибка удаления событий в статусе успешно',
                previous: $e
            );
        }
    }

    public function getFailedEventRecords(array $types = [], array $ids = [], array $producers = [], int $maxTries = 4): array
    {
        try {
            return OutboxModel::query()
                ->whereStatus(OutboxStatusEnum::Failed)
                ->when(
                    value: !empty($types),
                    callback: fn (Builder $q) => $q->whereIn('event_type', $types)
                )
                ->when(
                    value: !empty($ids),
                    callback: fn (Builder $q) => $q->whereIn('event_id', $ids)
                )
                ->when(
                    value: !empty($producers),
                    callback: fn (Builder $q) => $q->whereIn('producer', $producers)
                )
                ->when(
                    value: $maxTries > 0,
                    callback: fn (Builder $q) => $q->where('tries_count', '<', $maxTries)
                )
                ->get()
                ->all();
        } catch (Throwable $e) {
            throw new OutboxException(
                message: 'Ошибка получения записей событий в статусе провалено',
                previous: $e
            );
        }
    }
}
