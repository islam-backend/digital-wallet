<?php

namespace App\Http\Controllers;
use App\Application\Payment\DTOs\WebhookDTO;
use App\Application\Payment\UseCases\HandleWebhook;
use App\Http\Requests\ValidateWebhook;
use App\Application\Payment\Traits\ResponseApiTrait;

class WebhookController
{
    use ResponseApiTrait;

    public function __construct(HandleWebhook $handleWebhook)
    {
        $this->handleWebhook = $handleWebhook;
    }

    public function handleWebhook(ValidateWebhook $request)
    {
        $webhookDTO = new WebhookDTO($request->input('webhook_url'));

        $webhookData = $this->handleWebhook->processWebhook($webhookDTO);

        return $this->successResponse(
            $webhookData,
            'Webhook processed successfully'
        );
    }
}
