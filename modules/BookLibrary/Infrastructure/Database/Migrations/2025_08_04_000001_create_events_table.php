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
        Schema::create('versions', function (Blueprint $table): void {
            $table->uuid('id')->primary()->comment('Идентификатор события');
            $table->string('type')->comment('Тип события');
            $table->integer('version')->comment('Версия события');
            $table->uuid('aggregate_id')->comment('Идентификатор агрегата');
            $table->integer('aggregate_version')->comment('Версия агрегата');
            $table->jsonb('payload')->comment('Контекст события');
            $table->text('body')->comment('Сериализованный объект события');
            $table->boolean('is_canceled')->comment('Флаг отката события');
            $table->boolean('is_historical')->comment('Флаг историчности события');
            $table->uuid('user_id')->comment('Идентификатор пользователя, запустившего событие')->nullable();
            $table->timestamp('created_at')->comment('Дата и время создания события');
            $table->timestamp('updated_at')->comment('Дата и время изменения события');

            $table->index('aggregate_id');
            $table->index('user_id');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versions');
    }
};
