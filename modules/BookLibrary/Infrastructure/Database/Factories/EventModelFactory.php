<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\BookLibrary\Infrastructure\Models\EventModel;

final class EventModelFactory extends Factory
{
    protected $model = EventModel::class;

    public function definition(): array
    {
        return [
            'id' => Str::orderedUuid()->toString(),
            'aggregate_id' => Str::orderedUuid()->toString(),
            'aggregate_version' => $this->faker->numberBetween(1, 100),
            'type' => $this->faker->word(),
            'version' => $this->faker->numberBetween(1, 100),
            'payload' => '[]',
            'body' => '{}',
            'is_historical' => $this->faker->boolean(),
            'is_canceled' => $this->faker->boolean(),
            'user_id' => Str::orderedUuid()->toString(),
        ];
    }
}
