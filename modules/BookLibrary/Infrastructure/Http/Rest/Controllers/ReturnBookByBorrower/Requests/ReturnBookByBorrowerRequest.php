<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\Dto\ReturnBookByBorrowerDto;
use Symfony\Component\HttpFoundation\Response;

/**
 * Запрос на возврат книги арендатором
 */
final class ReturnBookByBorrowerRequest extends FormRequest
{
    /**
     * Проверить права пользователя на возврат книги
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
    public function toActionDto(): ReturnBookByBorrowerDto
    {
        $validated = $this->validated();

        return new ReturnBookByBorrowerDto(
            bookId: new BookId($validated['book_id']),
            userId: new UserId($validated['user_id']),
        );
    }
}
