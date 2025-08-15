<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Connection;

/**
 * Eloquent модель арендатора
 */
final class BorrowerModel extends Model
{
    use HasFactory;
    use HasUuids;

    protected $connection = Connection::NAME;

    protected $table = 'borrowers';

    protected $guarded = [];

    public function book(): BelongsTo
    {
        return $this->belongsTo(BookModel::class, 'book_id');
    }
}
