<?php

declare(strict_types=1);

namespace Modules\BookLibrary\Domain\Collections\Borrower;

use DomainException;
use Modules\BookLibrary\Domain\Collections\Borrower\Exceptions\BorrowerNotFoundException;
use Modules\BookLibrary\Domain\Collections\Borrower\Exceptions\BorrowersArrayHasInvalidKeysException;
use Modules\BookLibrary\Domain\Entities\Borrower\Borrower;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\BorrowerId\BorrowerId;
use Modules\BookLibrary\Domain\Entities\Borrower\ValueObjects\UserId\UserId;
use Override;
use RuntimeException;

/**
 * Коллекция арендаторов книги
 */
final class BorrowerCollection implements BorrowerCollectionInterface
{
    /**
     * @param array<string|int, Borrower> $borrowers
     */
    public function __construct(private array $borrowers)
    {
        if (empty($this->borrowers)) {
            return;
        }

        if (!isset($this->borrowers[0])) {
            try {
                $firstKey = array_key_first($this->borrowers);
                $res = new BorrowerId($firstKey);
                if ($res->isEqual($this->borrowers[$firstKey]->id)) {
                    return;
                }
                throw new RuntimeException('Ключ массива не соответствует идентификатору арендатора');
            } catch (DomainException|RuntimeException $e) {
                throw new BorrowersArrayHasInvalidKeysException(
                    message: 'Некорректные ключи в массиве арендаторов',
                    previous: $e,
                );
            }
        }

        $count = count($this->borrowers);

        for ($i = 0; $i < $count; $i++) {
            $this->borrowers[$this->borrowers[$i]->id->asString()] = $this->borrowers[$i];
            unset($this->borrowers[$i]);
        }
    }

    #[Override]
    public function findById(BorrowerId $id): Borrower
    {
        if (isset($this->borrowers[$id->asString()])) {
            return $this->borrowers[$id->asString()];
        }

        throw new BorrowerNotFoundException(sprintf('Арендатор с ID %s не найден', $id->asString()));
    }

    #[Override]
    public function findByUserId(UserId $userId): Borrower
    {
        foreach ($this->borrowers as $borrower) {
            if ($borrower->userId->isEqual($userId)) {
                return $borrower;
            }
        }

        throw new BorrowerNotFoundException(sprintf('Арендатор с ID пользователя %s не найден', $userId->asString()));
    }

    #[Override]
    public function getAll(): array
    {
        return array_values($this->borrowers);
    }

    #[Override]
    public function count(): int
    {
        return count($this->borrowers);
    }

    #[Override]
    public function hasActiveBorrower(Borrower $borrower): bool
    {
        foreach ($this->getAll() as $b) {
            if ($b->id->isEqual($borrower->id)) {
                return true;
            }
        }

        return false;
    }
}
