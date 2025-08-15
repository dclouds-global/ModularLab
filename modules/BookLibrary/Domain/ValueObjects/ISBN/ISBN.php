<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\ValueObjects\ISBN;

use JsonSerializable;
use Modules\BookLibrary\Domain\ValueObjects\ISBN\Exceptions\InvalidISBNException;

/**
 * Книжный номер
 */
final readonly class ISBN implements JsonSerializable
{
    private const PATTERN = '/^ISBN-[0-9]{4}$/';

    public function __construct(private string $value)
    {
        $this->validate();
    }

    public function asString(): string
    {
        return $this->value;
    }

    public function isEqual(ISBN $other): bool
    {
        return $this->value === $other->asString();
    }

    private function validate(): void
    {
        if (!preg_match(self::PATTERN, $this->value)) {
            throw new InvalidISBNException("Невалидный ISBN: {$this->value}");
        }
    }

    public function jsonSerialize(): string
    {
        return $this->asString();
    }
}
