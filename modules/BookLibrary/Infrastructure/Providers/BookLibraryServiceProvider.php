<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\BookLibrary\Application\Database\Transaction\Factories\BookLibraryTransactionFactoryInterface;
use Modules\BookLibrary\Application\EventDispatchers\BookLibraryEventDispatcherInterface;
use Modules\BookLibrary\Application\Repositories\Event\BookEventRepositoryInterface;
use Modules\BookLibrary\Application\Repositories\Projection\BookProjectionRepositoryInterface;
use Modules\BookLibrary\Application\Services\Outbox\BookLibraryOutboxServiceInterface;
use Modules\BookLibrary\Infrastructure\Database\Transaction\Factories\BookLibraryTransactionFactory;
use Modules\BookLibrary\Infrastructure\EventDispatchers\BookLibraryEventDispatcher;
use Modules\BookLibrary\Infrastructure\Repositories\Event\BookEventQueryBuilderRepository;
use Modules\BookLibrary\Infrastructure\Repositories\Projection\BookProjectionQueryBuilderRepository;
use Modules\BookLibrary\Infrastructure\Services\Outbox\BookLibraryOutboxService;

/**
 * Service Provider модуля BookLibrary
 */
final class BookLibraryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        // Repositories
        BookEventRepositoryInterface::class => BookEventQueryBuilderRepository::class,
        BookProjectionRepositoryInterface::class => BookProjectionQueryBuilderRepository::class,

        // Event Dispatchers
        BookLibraryEventDispatcherInterface::class => BookLibraryEventDispatcher::class,

        // Transactions
        BookLibraryTransactionFactoryInterface::class => BookLibraryTransactionFactory::class,

        // Outbox
        BookLibraryOutboxServiceInterface::class => BookLibraryOutboxService::class,
    ];

    /**
     * Register services
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../Config/config.php', 'book_library');
        $this->mergeDatabaseConnections();

        $this->app->register(BookLibraryEventServiceProvider::class);
        $this->app->register(BookLibraryRouteServiceProvider::class);
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/migrations');
    }

    private function mergeDatabaseConnections(): void
    {
        $moduleConnections = config('book_library.database.connections', []);

        foreach ($moduleConnections as $name => $connection) {
            config(["database.connections.{$name}" => $connection]);
        }
    }
}
