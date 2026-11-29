<?php 

namespace App\Infrastructure\Payment\Database\Repositories;

use App\Models\Transaction;

class TransactionRepository 
{
    public function saveTransactions(array $transactions): array
    {
        $ids = [];

        foreach ($transactions as $transaction) {
            $data = $transaction['data'];

            $existingTransaction = $this->getTransactionsByReference([$data['reference']]);

            if ($existingTransaction) {
                $ids[] = $existingTransaction->id;
                continue;
            }

            $ids[] = Transaction::create([
                'bank'      => $transaction['bank'],
                'date'      => $data['date'],
                'amount'    => str_replace(',', '.', (string) $data['amount']),
                'reference' => $data['reference'],
                'meta_data' => $data['meta_data'] ?? null,
                'user_id'   => Null,
            ])->id;
        }

        return $ids;
    }

    public function getTransactionById($id)
    {
        return Transaction::find($id);
    }
    public function getTransactionsByReference(array $references)
    {
        return Transaction::where('reference', $references)->first();
    }
    public function getTransactions()
    {
        return Transaction::get();
    }
}