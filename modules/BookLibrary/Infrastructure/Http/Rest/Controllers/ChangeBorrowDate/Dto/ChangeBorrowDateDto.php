<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Infrastructure\Http\Rest\Controllers\ChangeBorrowDate\Dto;

use Modules\BookLibrary\Application\Actions\ChangeBookBorrowDate\Dto\ChangeBookBorrowDateActionDtoInterface;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * DTO для изменения даты возврата книги
 */
final readonly class ChangeBorrowDateDto implements ChangeBookBorrowDateActionDtoInterface
{
    public function __construct(
        public BookId $bookId,
        public BorrowerId $borrowerId,
        public BorrowDate $borrowUntil,
    ) {
        //
    }
}
