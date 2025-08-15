<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks;

use Illuminate\Http\JsonResponse;
use LogicException;
use Modules\BookLibrary\Application\Actions\GetBooks\GetBooksAction;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\Requests\GetBooksRequest;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\ViewModels\GetBooksViewModel;

/**
 * Контроллер для получения списка книг
 */
final readonly class GetBooksController
{
    public function __construct(
        private GetBooksAction $getBooksAction,
    ) {
        //
    }

    /**
     * Обработка получения списка книг
     */
    public function __invoke(GetBooksRequest $request): JsonResponse
    {
        try {
            $paginator = $this->getBooksAction->run($request->toActionDto());

            $responseData = GetBooksViewModel::fromPaginator($paginator);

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
