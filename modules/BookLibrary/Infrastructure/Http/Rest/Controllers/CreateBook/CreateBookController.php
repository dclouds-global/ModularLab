<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook;

use Illuminate\Http\JsonResponse;
use LogicException;
use Modules\BookLibrary\Application\Actions\CreateBook\CreateBookAction;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\Requests\CreateBookRequest;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\CreateBook\ViewModels\CreateBookViewModel;

/**
 * Контроллер для создания книги
 */
final readonly class CreateBookController
{
    public function __construct(
        private CreateBookAction $createBookAction,
    ) {
        //
    }

    /**
     * Обработка создания книги
     */
    public function __invoke(CreateBookRequest $request): JsonResponse
    {
        try {
            $book = $this->createBookAction->run($request->toActionDto());

            $responseData = CreateBookViewModel::fromModel($book);

            return response()->json($responseData->toArray());
        } catch (LogicException $e) {
            return response()->json(
                data: [
                    'message' => $e->getMessage(),
                ],
                status: JsonResponse::HTTP_BAD_REQUEST,
            );
        }
    }
}
