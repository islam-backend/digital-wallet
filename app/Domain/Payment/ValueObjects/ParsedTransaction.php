<?php

namespace App\Domain\Payment\ValueObjects;

use App\Domain\Payment\Enum\BankType;

final readonly class ParsedTransaction
{
    public function __construct(
        public string $reference,
        public Money $money,
        public \DateTimeImmutable $dateTime,
        public BankType $bankType,
        public ?array $notes = null
    )
    {
        if (trim($this->reference) === '') {
            throw new \InvalidArgumentException('Reference must be provided');
        }
    }
}
