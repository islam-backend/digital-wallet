<?php

namespace App\Domain\Payment\ValueObjects;

final readonly class ProcessedLines
{
    /**
     * @param ParsedTransaction[] $parsedTransactions
     * @param RejectedLine[] $rejectedLines
     */
    public function __construct(
        public array $parsedTransactions,
        public array $rejectedLines,
    )
    {

    }
}
