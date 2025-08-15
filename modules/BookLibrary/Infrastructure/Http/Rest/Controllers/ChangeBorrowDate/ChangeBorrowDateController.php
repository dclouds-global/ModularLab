<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate;

use Illuminate\Http\JsonResponse;
use LogicException;
use Modules\BookLibrary\Application\Actions\ChangeBookBorrowDate\ChangeBookBorrowDateAction;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\Requests\ChangeBorrowDateRequest;
use Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\ViewModels\ChangeBorrowDateViewModel;

/**
 * Контроллер для изменения даты возврата книги
 */
final readonly class ChangeBorrowDateController
{
    public function __construct(
        private ChangeBookBorrowDateAction $changeBookBorrowDateAction,
    ) {
        //
    }

    /**
     * Обработка изменения даты возврата книги
     */
    public function __invoke(ChangeBorrowDateRequest $request): JsonResponse
    {
        try {
            $book = $this->changeBookBorrowDateAction->run($request->toActionDto());

            $responseData = ChangeBorrowDateViewModel::fromModel($book);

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
