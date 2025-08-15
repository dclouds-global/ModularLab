<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Database\Factories;

use Dclouds\Ddd\Outbox\Enums\OutboxStatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\BookLibrary\Infrastructure\Models\OutboxModel;

final class OutboxModelFactory extends Factory
{
    protected $model = OutboxModel::class;

    public function definition(): array
    {
        return [
            'id' => Str::orderedUuid()->toString(),
            'event_id' => Str::orderedUuid()->toString(),
            'event_type' => $this->faker->word(),
            'event_body' => json_encode([
                'task_id' => Str::orderedUuid()->toString(),
            ]),
            'producer' => $this->faker->word(),
            'status' => OutboxStatusEnum::Pending->value,
            'tries_count' => 0,
        ];
    }
}
