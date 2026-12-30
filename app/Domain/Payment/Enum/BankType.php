<?php

namespace App\Domain\Payment\Enum;

enum BankType : string
{
    case Acme = 'acme';
    case PayTech = 'paytech';
}
