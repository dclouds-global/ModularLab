<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Routes;

use Illuminate\Support\Facades\Route;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\BorrowBookController;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\ChangeBorrowDateController;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\CreateBookController;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\GetBooksController;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\ReturnBookByBorrowerController;

Route::prefix('api/v1')
    ->name('book-library.')
    ->group(function () {
        // Создать книгу
        Route::post('books', CreateBookController::class)
            ->name('books.create');

        // Арендовать книгу
        Route::post('borrow', BorrowBookController::class)
            ->name('books.borrow');

        // Возврат книги арендатором
        Route::post('return', ReturnBookByBorrowerController::class)
            ->name('books.return');

        // Изменить дату аренды книги
        Route::post('change-borrow-date', ChangeBorrowDateController::class)
            ->name('books.change-borrow-date');

        // Получить список книг
        Route::get('books', GetBooksController::class)
            ->name('books.get');
    });
