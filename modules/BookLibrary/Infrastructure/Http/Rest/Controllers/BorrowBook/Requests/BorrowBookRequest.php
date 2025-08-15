<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\Dto\BorrowBookDto;
use Symfony\Component\HttpFoundation\Response;

/**
 * Запрос на аренду книги
 */
final class BorrowBookRequest extends FormRequest
{
    /**
     * Проверить права пользователя на аренду книги
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Получить правила валидации
     */
    public function rules(): array
    {
        return [
            'book_id' => [
                'required',
                'string',
                'uuid',
            ],
            'user_id' => [
                'required',
                'string',
                'uuid',
            ],
            'borrowed_at' => [
                'required',
                'date',
                'date_format:Y-m-d H:i:s',
            ],
            'borrow_until' => [
                'required',
                'date',
                'date_format:Y-m-d H:i:s',
            ],
        ];
    }

    /**
     * Обработка ошибок валидации
     */
    protected function failedValidation($validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Ошибка валидации',
                'errors' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }

    /**
     * Получить DTO для передачи в Action
     */
    public function toActionDto(): BorrowBookDto
    {
        $validated = $this->validated();

        return new BorrowBookDto(
            bookId: new BookId($validated['book_id']),
            userId: new UserId($validated['user_id']),
            borrowedAt: new BorrowDate($validated['borrowed_at']),
            borrowUntil: new BorrowDate($validated['borrow_until']),
        );
    }
}
