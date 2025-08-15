<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId;

use Dclouds\Ddd\ValueObjects\Uuid\Uuid;

/**
 * VO Идентификатор арендатора
 */
final class BorrowerId extends Uuid
{
    protected string $typeName = 'Идентификатор арендатора';
}
