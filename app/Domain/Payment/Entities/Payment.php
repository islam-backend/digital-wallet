<?php 

namespace App\Domain\Payment\Entities;

class Payment
{
    public function __construct(
        public readonly string $date,
        public readonly int $amount,
        public readonly string $reference,
        public readonly array $metaData = [],
    ) {}

    private string $date;
    private float $amount;
    private string $reference;
    private string $metaData; // i should pass the class that will proccess the meta data

}