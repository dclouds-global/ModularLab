<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower;

use Illuminate\Http\JsonResponse;
use LogicException;
use Modules\BookLibrary\Application\Actions\ReturnBookByBorrower\ReturnBookByBorrowerAction;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\Requests\ReturnBookByBorrowerRequest;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\ViewModels\ReturnBookByBorrowerViewModel;

/**
 * Контроллер для возврата книги арендатором
 */
final readonly class ReturnBookByBorrowerController
{
    public function __construct(
        private ReturnBookByBorrowerAction $returnBookByBorrowerAction,
    ) {
        //
    }

    /**
     * Обработка возврата книги арендатором
     */
    public function __invoke(ReturnBookByBorrowerRequest $request): JsonResponse
    {
        try {
            $book = $this->returnBookByBorrowerAction->run($request->toActionDto());

            $responseData = ReturnBookByBorrowerViewModel::fromModel($book);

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
