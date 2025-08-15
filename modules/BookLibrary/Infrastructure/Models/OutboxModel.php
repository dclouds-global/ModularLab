<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Models;

use Dclouds\Ddd\Contracts\Outbox\OutboxRecordInterface;
use Dclouds\Ddd\Outbox\Enums\OutboxStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\BookLibrary\Infrastructure\Database\Factories\OutboxModelFactory;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;

/**
 * Модель outbox
 *
 * @property string $id Идентификатор записи
 * @property string $event_id Идентификатор события
 * @property string $event_type Тип события (название события)
 * @property string $event_body Сериализованное тело события
 * @property string $producer Название класса продюсера события
 * @property OutboxStatusEnum $status Статус обработки события конкретным продюсером
 * @property int $tries_count Количество попыток обработки события
 * @property \Carbon\CarbonInterface $created_at Время создания записи
 * @property \Carbon\CarbonInterface $updated_at Время обновления записи
 * @method static \Modules\Dram\Infrastructure\Database\Factories\OutboxModelFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereEventBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereEventType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereProducer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereTriesCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OutboxModel whereUpdatedAt($value)
 * @mixin \Eloquent
 */
final class OutboxModel extends Model implements OutboxRecordInterface
{
    use HasFactory;
    use HasUuids;

    protected $connection = Connection::NAME;

    protected $table = 'outbox';

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'status' => OutboxStatusEnum::class,
    ];

    public string $eventId {
        get => $this->getAttribute('event_id');
        set {
            $this->setAttribute('event_id', $value);
        }
    }

    public string $eventType {
        get => $this->getAttribute('event_type');
        set {
            $this->setAttribute('event_type', $value);
        }
    }

    public string $eventBody {
        get => $this->getAttribute('event_body');
        set {
            $this->setAttribute('event_body', $value);
        }
    }

    public string $producer {
        get => $this->getAttribute('producer');
        set {
            $this->setAttribute('producer', $value);
        }
    }

    public OutboxStatusEnum $status {
        get => $this->getAttribute('status');
        set {
            $this->setAttribute('status', $value);
        }
    }

    public int $triesCount {
        get => $this->getAttribute('tries_count');
        set {
            $this->setAttribute('tries_count', $value);
        }
    }

    protected static function newFactory(): OutboxModelFactory|Factory
    {
        return OutboxModelFactory::new();
    }
}
