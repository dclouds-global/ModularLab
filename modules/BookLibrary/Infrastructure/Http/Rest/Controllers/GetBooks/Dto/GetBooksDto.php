<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\GetBooks\Dto;

use Modules\BookLibrary\Application\Actions\GetBooks\Dto\GetBooksActionDtoInterface;

/**
 * DTO для получения списка книг
 */
final readonly class GetBooksDto implements GetBooksActionDtoInterface
{
    public function __construct(
        public int $page,
        public int $perPage,
    ) {
        //
    }
}
