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
            $table->uuid('aggregate_id')->primary()->comment('Идентификатор агрегата');
            $table->integer('aggregate_version')->comment('Версия агрегата');

            $table->index('aggregate_id');
            $table->index('aggregate_version');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versions');
    }
};
