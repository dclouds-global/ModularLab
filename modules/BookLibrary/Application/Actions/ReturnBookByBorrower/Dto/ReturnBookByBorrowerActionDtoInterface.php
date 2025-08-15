<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\ReturnBookByBorrower\Dto;

use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * Интерфейс DTO для Action возврата книги арендатором
 */
interface ReturnBookByBorrowerActionDtoInterface
{
    /**
     * Идентификатор книги
     */
    public BookId $bookId {get;}

    /**
     * Идентификатор пользователя
     */
    public UserId $userId {get;}
}
