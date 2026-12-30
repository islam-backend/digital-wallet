<?php

namespace App\Domain\Payment\ValueObjects;


final readonly class Money
{
    private  function __construct(private int $minorUnits){
        if($minorUnits <= 0){
            throw new \InvalidArgumentException("Minor unit must be greater than 0");
        }
    }
    public static function fromMinor(int $minorUnitsInt): self
    {
        return new self($minorUnitsInt);
    }
    public static function fromString(string $UnitString): self
    {
//        $commaRemoved = str_replace(",","", $UnitString);
        $parts = explode(".", $UnitString);
        if (count($parts) > 2) {
            throw new \InvalidArgumentException('Money must have at most one decimal point');
        }
        if (count($parts) === 2 && $parts[1] === '') {
            throw new \InvalidArgumentException('Money must have digits after the decimal point');
        }
        $minor = $parts[0];
        $fraction = $parts[1] ?? '';

        $fraction = str_pad($fraction, 2, '0', STR_PAD_RIGHT);

        if (!ctype_digit($minor)) {
            throw new \InvalidArgumentException('Money Must be a number');
        }
        if (!ctype_digit($fraction)) {
            throw new \InvalidArgumentException('Fraction Must be a number');
        }
        if(strlen($fraction) > 2){
            throw new \InvalidArgumentException('Fraction Must be 2 decimal numbers');
        }
        $money = (int)($minor . $fraction);
        return new self($money);
    }
    public function getMinorUnits(): int{
        return $this->minorUnits;
    }
}
