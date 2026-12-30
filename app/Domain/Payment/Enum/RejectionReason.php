<?php

namespace App\Domain\Payment\Enum;

enum RejectionReason: string
{
    case MalformedLine = 'malformed_line';
    case InvalidAmount = 'invalid_amount';
    case InvalidDate = 'invalid_date';
    case MissingReference = 'missing_reference';
}
