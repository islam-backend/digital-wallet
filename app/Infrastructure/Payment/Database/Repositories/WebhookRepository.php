<?php 

namespace App\Infrastructure\Payment\Database\Repositories;

use App\Models\Webhook;

class WebhookRepository 
{
    public function saveWebhook($webhookData)
    {
        $webhook = new Webhook();
        $webhook->body = json_encode($webhookData);
        $webhook->status = 'pending';
        $webhook->save();

        return $webhook->id;
    }

    public function getWebhookById($id)
    {
        return Webhook::find($id);
    }
    public function markAsProcessed($id)
    {
        $webhook = Webhook::find($id);
        if ($webhook) {
            $webhook->status = 'processed';
            $webhook->processed_at = now();
            $webhook->save();
        }
    }
}