<?php

namespace App\Domain\Payment\Interface;

use App\Domain\Payment\ValueObjects\ProcessedLines;

interface ParserInterface
{
    public function parse(string $webhook): ProcessedLines;
}
