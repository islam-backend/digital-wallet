<?php

namespace App\Application\Payment\DTOs;

use App\Http\Requests\ValidateWebhook;

final readonly class WebhookDTO 
{
    public function __construct(
        public string $url
    )
    {}
    public static function fromRequest(ValidateWebhook $request): self
    {
        return new self(
            url: $request->validated('webhook_url')
        );
    }
    public static function toResponse($webhook): array
    {
        return [
            'id' => $webhook->id,
            'transaction' => $webhook->transaction ? [
                'id'        => $webhook->transaction->id,
                'bank'      => $webhook->transaction->bank,
                'amount'    => $webhook->transaction->amount,
                'date'      => $webhook->transaction->date,
                'reference' => $webhook->transaction->reference,
                'meta_data' => $webhook->transaction->meta_data,
            ] : null,
            'status' => $webhook->status,
            'error'=> $webhook->error,
            'processed_at' => $webhook->processed_at,
            'created_at' => $webhook->created_at,
            'updated_at' => $webhook->updated_at,
        ];
    }

    public static function toResponseCollection($webhooks): array
    {
        return $webhooks->map(function ($webhook) {
            return self::toResponse($webhook);
        })->toArray();
    }

}
