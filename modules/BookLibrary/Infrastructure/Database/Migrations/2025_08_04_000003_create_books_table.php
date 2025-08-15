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
        Schema::create('books', static function (Blueprint $table): void {
            $table->uuid('id')->primary()->comment('Идентификатор книги');
            $table->string('title')->comment('Название книги');
            $table->string('isbn')->comment('ISBN книги')->unique();
            $table->integer('total_copies')->comment('Количество копий');

            $table->timestamp('created_at')->comment('Время создания записи');
            $table->timestamp('updated_at')->comment('Время обновления записи');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
