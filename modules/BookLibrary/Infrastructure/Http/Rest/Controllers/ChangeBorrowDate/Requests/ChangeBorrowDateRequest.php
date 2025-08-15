<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\Dto\ChangeBorrowDateDto;
use Symfony\Component\HttpFoundation\Response;

/**
 * Запрос на изменение даты возврата книги
 */
final class ChangeBorrowDateRequest extends FormRequest
{
    /**
     * Проверить права пользователя на изменение даты возврата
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
            'borrower_id' => [
                'required',
                'string',
                'uuid',
            ],
            'borrow_until' => [
                'required',
                'date',
                'date_format:Y-m-d H:i:s',
                'after:now',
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
    public function toActionDto(): ChangeBorrowDateDto
    {
        $validated = $this->validated();

        return new ChangeBorrowDateDto(
            bookId: new BookId($validated['book_id']),
            borrowerId: new BorrowerId($validated['borrower_id']),
            borrowUntil: new BorrowDate($validated['borrow_until']),
        );
    }
}
