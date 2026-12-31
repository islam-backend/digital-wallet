<?php

namespace App\Infrastructure\Payment\Parsers;

use App\Domain\Payment\Enum\BankType;
use App\Domain\Payment\Enum\RejectionReason;
use App\Domain\Payment\Interface\ParserInterface;
use App\Domain\Payment\ValueObjects\Money;
use App\Domain\Payment\ValueObjects\ParsedTransaction;
use App\Domain\Payment\ValueObjects\ProcessedLines;
use App\Domain\Payment\ValueObjects\RejectedLine;

class PayTechParser implements ParserInterface
{
    //20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81
    public function parse(string $webhook): ProcessedLines{
        $rejectedLines = [];
        $parsedLines = [];
        foreach (explode("\n", $webhook) as $index => $line) {
            $lineNumber = $index + 1;

            $components = explode("#", $line);
            if (count($components) < 2 || count($components) > 3) {
                $rejectedLines[] = new RejectedLine(RejectionReason::MalformedLine, $lineNumber);
                continue;
            }
            $notes = null;

            if (isset($components[2])) {
                $parts = explode("/", $components[2]);

                if (count($parts) % 2 !== 0) {
                    $rejectedLines[] = new RejectedLine(RejectionReason::MalformedLine, $lineNumber);
                    continue;
                }

                $notes = [];
                for ($i = 0; $i < count($parts); $i += 2) {
                    $notes[$parts[$i]] = $parts[$i + 1];
                }
            }

            $splitDate = substr($components[0], 0, 8);
            $date = \DateTimeImmutable::createFromFormat('!Ymd', $splitDate);
            
            if($date === false || $date->format('Ymd') !== $splitDate) {
                $rejectedLines[] = new RejectedLine(RejectionReason::InvalidDate, $lineNumber);
                continue;
            }
            try {
                $splitMoney = substr($components[0], 8);
                $money = Money::fromString(str_replace(',', '.', $splitMoney));

            } catch (\InvalidArgumentException) {
                $rejectedLines[] = new RejectedLine(RejectionReason::InvalidAmount, $lineNumber);
                continue;
            }

            try {
                $parsedLines[] = new ParsedTransaction(
                    $components[1],
                    $money,
                    $date,
                    BankType::PayTech,
                    $notes
                );
            } catch (\InvalidArgumentException) {
                $rejectedLines[] = new RejectedLine(RejectionReason::MissingReference, $lineNumber);
                continue;
            }
        }
        return new ProcessedLines(
            $parsedLines,
            $rejectedLines
        );
    }
}
