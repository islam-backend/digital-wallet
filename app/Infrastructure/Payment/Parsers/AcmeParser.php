<?php

namespace App\Infrastructure\Payment\Parsers;

use App\Domain\Payment\Enum\BankType;
use App\Domain\Payment\Enum\RejectionReason;
use App\Domain\Payment\Interface\ParserInterface;
use App\Domain\Payment\ValueObjects\Money;
use App\Domain\Payment\ValueObjects\ParsedTransaction;
use App\Domain\Payment\ValueObjects\ProcessedLines;
use App\Domain\Payment\ValueObjects\RejectedLine;

class AcmeParser implements ParserInterface
{
    //156,50//202506159000001//20250615
    public function parse(string $webhook): ProcessedLines{
        $rejectedLines = [];
        $parsedLines = [];
        foreach (explode("\n", $webhook) as $index => $line) {
            $lineNumber = $index + 1;

            $components = explode("//", $line);
            if(count($components) !== 3) {
                $rejectedLines[] = new RejectedLine(RejectionReason::MalformedLine, $lineNumber);
                continue;
            }
            $date = \DateTimeImmutable::createFromFormat('!Ymd', $components[2]);


            if($date === false || $date->format('Ymd') !== $components[2]) {
                $rejectedLines[] = new RejectedLine(RejectionReason::InvalidDate, $lineNumber);
                continue;
            }
            try {
                $money = Money::fromString(str_replace(',', '.', $components[0]));

            } catch (\InvalidArgumentException) {
                $rejectedLines[] = new RejectedLine(RejectionReason::InvalidAmount, $lineNumber);
                continue;
            }
            try {
                $parsedLines[] = new ParsedTransaction(
                    $components[1],
                    $money,
                    $date,
                    BankType::Acme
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
