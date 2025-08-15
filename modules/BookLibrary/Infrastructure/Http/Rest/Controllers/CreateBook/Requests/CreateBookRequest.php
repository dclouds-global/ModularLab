<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Modules\BookLibrary\Domain\ValueObjects\BookCopies\BookCopies;
use Modules\BookLibrary\Domain\ValueObjects\BookTitle\BookTitle;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\ISBN;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\Dto\CreateBookDto;

use Symfony\Component\HttpFoundation\Response;

/**
 * Запрос на создание книги
 */
final class CreateBookRequest extends FormRequest
{
    /**
     * Проверить права пользователя на создание книги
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
            'title' => [
                'required',
                'string',
                'min:4',
                'max:255',
            ],
            'isbn' => [
                'required',
                'string',
            ],
            'total_copies' => [
                'required',
                'integer',
                'min:1',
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
    public function toActionDto(): CreateBookDto
    {
        $validated = $this->validated();

        return new CreateBookDto(
            title: new BookTitle($validated['title']),
            isbn: new ISBN($validated['isbn']),
            bookCopies: new BookCopies($validated['total_copies']),
        );
    }
}
