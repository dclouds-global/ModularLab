<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\BookLibrary\Domain\Enums\BookStatus;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;

/**
 * Eloquent модель книги
 */
final class BookModel extends Model
{
    use HasFactory;
    use HasUuids;

    protected $connection = Connection::NAME;

    protected $table = 'books';

    protected $guarded = [];

    protected $casts = [
        'status' => BookStatus::class,
    ];

    public function borrowers(): HasMany
    {
        return $this->hasMany(BorrowerModel::class, 'book_id');
    }
}
