<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\BorrowBook\Dto;

use Modules\BookLibrary\Application\Actions\BorrowBook\Dto\BorrowBookActionDtoInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * DTO для аренды книги
 */
final readonly class BorrowBookDto implements BorrowBookActionDtoInterface
{
    public function __construct(
        public BookId $bookId,
        public UserId $userId,
        public BorrowDate $borrowedAt,
        public BorrowDate $borrowUntil,
    ) {
        //
    }
}
