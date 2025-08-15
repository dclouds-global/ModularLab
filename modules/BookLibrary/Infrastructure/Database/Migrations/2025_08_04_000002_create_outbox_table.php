<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;

return new class() extends Migration {
    protected string $connection = Connection::NAME;

    public function up(): void
    {
        Schema::create('outbox', static function (Blueprint $table): void {
            $table->uuid('id')->primary()->comment('Идентификатор записи');
            $table->string('event_id')->comment('Идентификатор события');
            $table->string('event_type', 255)->comment('Тип события (название события)');
            $table->text('event_body')->comment('Сериализованное тело события');
            $table->string('producer', 512)->comment('Название класса продюсера события');
            $table->string('status', 255)->comment('Статус обработки события конкретным продюсером');
            $table->integer('tries_count')->default(0)->comment('Количество попыток обработки события');

            $table->timestamp('created_at')->comment('Время создания записи');
            $table->timestamp('updated_at')->comment('Время обновления записи');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outbox');
    }
};
