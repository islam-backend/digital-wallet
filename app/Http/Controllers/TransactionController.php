<?php

namespace App\Http\Controllers;
use App\Http\Requests\ValidateWebhook;
use App\Application\Payment\Traits\ResponseApiTrait;
use App\Application\Payment\UseCases\HandleTransaction;

class TransactionController
{
    use ResponseApiTrait;

    public function __construct(HandleTransaction $handleTransaction)
    {
        $this->handleTransaction = $handleTransaction;
    }
    public function getTransactions()
    {
        $transactions = $this->handleTransaction->getTransactions();

        return $this->successResponse(
            $transactions,
            'Transactions retrieved successfully',
            200
        );
    }
}
