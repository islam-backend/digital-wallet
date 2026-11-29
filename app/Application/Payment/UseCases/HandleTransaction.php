<?php

namespace App\Application\Payment\UseCases;

use Illuminate\Support\Str;
use App\Infrastructure\Payment\Database\Repositories\TransactionRepository;

class HandleTransaction 
{
    public function __construct(
        TransactionRepository $transactionRepository
    )
    {
        $this->transactionRepository = $transactionRepository;
    }
    public function getTransactions()
    {
        return $this->transactionRepository->getTransactions();
    }
}
    