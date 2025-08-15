<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Collections\Borrower\Exceptions;

use RuntimeException;

/**
 * При создании коллекции арендаторов, массив передаваемых арендаторов должен бить
 * либо списком, либо ассоциативным массивом, ключами в котором являются
 * идентификаторы арендаторов
 */
final class BorrowersArrayHasInvalidKeysException extends RuntimeException
{
    //
}
