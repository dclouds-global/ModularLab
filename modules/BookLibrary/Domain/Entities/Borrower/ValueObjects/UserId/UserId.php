<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId;

use Dclouds\Ddd\ValueObjects\Uuid\Uuid;

/**
 * Идентификатор пользователя
 */
final class UserId extends Uuid
{
    protected string $typeName = 'Идентификатор пользователя';
}
