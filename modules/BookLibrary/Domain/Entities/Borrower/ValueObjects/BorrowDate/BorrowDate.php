<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate;

use DateTimeImmutable;
use DateTimeInterface;
use JsonSerializable;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowDate\Exceptions\InvalidBorrowDateException;

/**
 * VO Дата аренды
 */
final readonly class BorrowDate implements JsonSerializable
{
    private const DATE_FORMAT = 'Y-m-d H:i:s';

    private DateTimeImmutable $date;

    public function __construct(string $dateString)
    {
        $this->date = DateTimeImmutable::createFromFormat(self::DATE_FORMAT, $dateString);

        if (!$this->date) {
            throw new InvalidBorrowDateException("Невалидная дата: {$dateString}");
        }

        $this->validate();
    }

    /**
     * Получить строковое представление даты
     */
    public function asString(): string
    {
        return $this->date->format(self::DATE_FORMAT);
    }

    /**
     * Получить дату в виде DateTimeImmutable
     */
    public function asDateTime(): DateTimeImmutable
    {
        return $this->date;
    }

    /**
     * Проверить, меньше ли дата другой даты
     */
    public function lt(DateTimeInterface $other): bool
    {
        return $this->date < $other;
    }

    /**
     * Проверить, больше ли дата другой даты
     */
    public function gt(DateTimeInterface $other): bool
    {
        return $this->date > $other;
    }

    /**
     * Проверить, равна ли дата другой дате
     */
    public function isEqual(DateTimeInterface $other): bool
    {
        return $this->date->getTimestamp() === $other->getTimestamp();
    }

    private function validate(): void
    {
        $now = new DateTimeImmutable();

        if ($this->date > $now) {
            throw new InvalidBorrowDateException('Дата аренды не может быть в будущем');
        }
    }

    public function jsonSerialize(): string
    {
        return $this->asString();
    }
}
