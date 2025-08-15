<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook;

use Illuminate\Http\JsonResponse;
use LogicException;
use Modules\BookLibrary\Application\Actions\BorrowBook\BorrowBookAction;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\Requests\BorrowBookRequest;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\ViewModels\BorrowBookViewModel;

/**
 * Контроллер для аренды книги
 */
final readonly class BorrowBookController
{
    public function __construct(
        private BorrowBookAction $borrowBookAction,
    ) {
        //
    }

    /**
     * Обработка аренды книги
     */
    public function __invoke(BorrowBookRequest $request): JsonResponse
    {
        try {
            $book = $this->borrowBookAction->run($request->toActionDto());

            $responseData = BorrowBookViewModel::fromModel($book);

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
