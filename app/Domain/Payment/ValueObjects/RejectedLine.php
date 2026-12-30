<?php

namespace App\Domain\Payment\ValueObjects;

use App\Domain\Payment\Enum\RejectionReason;

final readonly class RejectedLine
{
    public function __construct(
        public RejectionReason $reason,
        public int $lineNumber,
    ) {
        if ($lineNumber < 1) {
            throw new \InvalidArgumentException('Line number must start from 1');
        }
    }
}
