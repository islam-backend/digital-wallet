<?php 

namespace App\Infrastructure\Payment\Database\Repositories;

use App\Models\Webhook;

class WebhookRepository 
{
    public function saveWebhook($webhookCount,$lines)
    {
        for ($i = 0; $i < $webhookCount; $i++) {
            $webhook = new Webhook();
            $webhook->status = 'pending';
            $webhook->save();
            $webhookIds[] = $webhook->id;
        }

        return $webhookIds;
    }

    public function getWebhookById($id)
    {
        return Webhook::with('transaction')->find($id);
    }
    public function markAsProcessed($ids, $transactionIds)
    {
        foreach ($ids as $index => $id) {
            $webhook = Webhook::find($id);

            if ($webhook) {
                $webhook->status = 'processed';
                $webhook->transaction_id = $transactionIds[$index] ?? null;
                $webhook->processed_at = now();
                $webhook->save();
            }
        }
    }
    public function getWebhooks()
    {
        return Webhook::with('transaction')->where('transaction_id', '!=', null)->get();
    }
}