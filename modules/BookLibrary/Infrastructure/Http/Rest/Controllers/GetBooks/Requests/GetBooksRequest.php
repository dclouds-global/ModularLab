<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\Dto\GetBooksDto;
use Symfony\Component\HttpFoundation\Response;

/**
 * Запрос на получение списка книг
 */
final class GetBooksRequest extends FormRequest
{
    /**
     * Проверить права пользователя на получение списка книг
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
            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],
            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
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
    public function toActionDto(): GetBooksDto
    {
        $validated = $this->validated();

        return new GetBooksDto(
            page: $validated['page'] ?? 1,
            perPage: $validated['per_page'] ?? 15,
        );
    }
}
