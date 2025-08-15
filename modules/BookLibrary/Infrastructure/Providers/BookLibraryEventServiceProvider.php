<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider;
use Modules\BookLibrary\Domain\Events\BookBorrowedEvent;
use Modules\BookLibrary\Domain\Events\BorrowerReturnedBookEvent;
use Modules\BookLibrary\Infrastructure\Listeners\BookBorrowEvent\InsertBorrowerToDatebaseListener;
use Modules\BookLibrary\Infrastructure\Listeners\BorrowerReturnedBookEvent\DeleteBorrowerFromDatebaseListener;

/**
 * Провайдер для регистрации слушателей на события
 */
final class BookLibraryEventServiceProvider extends EventServiceProvider
{
    protected $listen = [
        BookBorrowedEvent::class => [
            InsertBorrowerToDatebaseListener::class,
        ],
        BorrowerReturnedBookEvent::class => [
            DeleteBorrowerFromDatebaseListener::class,
        ],
    ];
}
