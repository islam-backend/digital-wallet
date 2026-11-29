<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Application\Payment\DTOs\WebhookDTO;
use App\Application\Payment\UseCases\HandleWebhook;

class ProcessWebhook implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $webhookIds,
        public string $body
    ) {}

    /**
     * Execute the job.
     */
    public function handle(HandleWebhook $handleWebhook): void
    {
        $handleWebhook->processWebhook($this->webhookIds, $this->body);
    }
}
