<?php

namespace App\Http\Controllers;
use App\Application\Payment\DTOs\WebhookDTO;
use App\Application\Payment\UseCases\HandleWebhook;
use App\Http\Requests\ValidateWebhook;
use App\Application\Payment\Traits\ResponseApiTrait;
use App\Jobs\ProcessWebhook;

class WebhookController
{
    use ResponseApiTrait;

    public function __construct(HandleWebhook $handleWebhook)
    {
        $this->handleWebhook = $handleWebhook;
    }

    public function receiveWebhook(ValidateWebhook $request)
    {
        $webhookIds = $this->handleWebhook->receiveWebhook(WebhookDTO::fromRequest($request));

        return $this->successResponse(
            [
                'ids' => $webhookIds
            ],
            'Webhook received',
            202
        );
    }

    public function getwebhookById($id)
    {
        $webhook = $this->handleWebhook->getWebhookById($id);

        return $this->successResponse(
            WebhookDTO::toResponse($webhook),
            'Webhook retrieved successfully',
            200
        );
    }
    public function getwebhooks()
    {
        $webhooks = $this->handleWebhook->getWebhooks();

        return $this->successResponse(
            WebhookDTO::toResponseCollection($webhooks),
            'Webhooks retrieved successfully',
            200
        );
    }
    public function generateXml($webhookId)
    {
        $webhookData = $this->handleWebhook->generateXml($webhookId);

        return view('xml', [
            'webhookData' => $webhookData
        ]);
    }
}
