<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\ChangeBookBorrowDate\Dto;

use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\BorrowDate;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * Интерфейс DTO для Action изменения даты возврата книги
 */
interface ChangeBookBorrowDateActionDtoInterface
{
    /**
     * Идентификатор книги
     */
    public BookId $bookId {get;}

    /**
     * Идентификатор арендатора
     */
    public BorrowerId $borrowerId {get;}

    /**
     * Дата возврата
     */
    public BorrowDate $borrowUntil {get;}
}
