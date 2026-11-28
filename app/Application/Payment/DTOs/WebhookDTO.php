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
            'body' => json_decode($webhook->body)->url,
            'status' => $webhook->status,
            'error'=> $webhook->error,
            'processed_at' => $webhook->processed_at,
            'created_at' => $webhook->created_at,
            'updated_at' => $webhook->updated_at,
        ];
    }

}
