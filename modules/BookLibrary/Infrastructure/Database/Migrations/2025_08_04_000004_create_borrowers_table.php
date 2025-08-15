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
        Schema::create('borrowers', static function (Blueprint $table): void {
            $table->uuid('id')->primary()->comment('Идентификатор арендатора');
            $table->uuid('user_id')->comment('Идентификатор пользователя');
            $table->foreignUuid('book_id')->constrained()->cascadeOnDelete();
            $table->dateTimeTz('borrowed_at')->nullable()->comment('Дата и время взятия книги');
            $table->dateTimeTz('returned_until')->nullable()->comment('Дата и время возврата книги');

            $table->timestamp('created_at')->comment('Время создания записи');
            $table->timestamp('updated_at')->comment('Время обновления записи');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowers');
    }
};
