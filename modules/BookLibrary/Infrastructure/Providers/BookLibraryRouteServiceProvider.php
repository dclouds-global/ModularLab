<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

/**
 * Провайдер для регистрации маршрутов
 */
final class BookLibraryRouteServiceProvider extends RouteServiceProvider
{
    public function boot()
    {
        $this->routes(function () {
            Route::middleware([
                    'api',
                ])
                ->prefix('book-library')
                ->group(base_path('modules/BookLibrary/Infrastructure/Http/Rest/Routes/BookLibraryRoutes.php'));
        });
    }
}
