<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Application\Actions\BorrowBook\Dto;

use Modules\BookLibrary\Domain\Entities\Borrower\Factories\Dto\CreateBorrowerDtoInterface;
use Modules\BookLibrary\Domain\ValueObjects\BookId\BookId;

/**
 * Интерфейс DTO для Action аренды книги
 */
interface BorrowBookActionDtoInterface extends CreateBorrowerDtoInterface
{
    /**
     * Идентификатор книги
     */
    public BookId $bookId {get;}
}
