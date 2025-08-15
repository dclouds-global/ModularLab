<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ReturnBookByBorrower\Dto;

use Modules\BookLibrary\Application\Actions\ReturnBookByBorrower\Dto\ReturnBookByBorrowerActionDtoInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * DTO для возврата книги арендатором
 */
final readonly class ReturnBookByBorrowerDto implements ReturnBookByBorrowerActionDtoInterface
{
    public function __construct(
        public BookId $bookId,
        public UserId $userId,
    ) {
        //
    }
}
