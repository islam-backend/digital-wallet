<?php

namespace App\Application\Payment\UseCases;

use Illuminate\Support\Str;
use App\Infrastructure\Payment\Database\Repositories\WebhookRepository;
use App\Application\Payment\DTOs\WebhookDTO;
use App\Jobs\ProcessWebhook;

class HandleWebhook 
{
    public function __construct(WebhookRepository $webhookRepository)
    {
        $this->webhookRepository = $webhookRepository;
    }
    public function receiveWebhook($webhookDTO)
    {
        $webhookId = $this->webhookRepository->saveWebhook($webhookDTO);
        ProcessWebhook::dispatch($webhookId, $webhookDTO->url);

        return $webhookId;
    }

    public function processWebhook($id, $body)
    {
        $transactions = $this->parseWebhook(new WebhookDTO($body));
        $this->webhookRepository->markAsProcessed($id);
    }

    public function getWebhookById($id)
    {
        return $this->webhookRepository->getWebhookById($id);
    }

    private function parseWebhook($webhookDTO)
    {
        $lines = preg_split('/\R/', trim($webhookDTO->url), -1, PREG_SPLIT_NO_EMPTY);

        $transactions = [];

        foreach ($lines as $line) {
            $transactions[] = $this->parseLine(trim($line));
        }

        return $transactions;
    }

    private function parseLine($line)
    {
        if (Str::contains($line, '#')) {
            return [
                'bank' => 'PayTech',
                'data' => $this->handlePayTechWebhook($line),
            ];
        }

        return [
            'bank' => 'Acme',
            'data' => $this->handleAcmeWebhook($line),
        ];
    }
    public function handleAcmeWebhook($url)
    {
        $date = $this->handleDate($url);
        $amount = $this->handleAmount($url);
        $reference = $this->handleReference($url);
        return [
            'date' => $date,
            'amount' => $amount,
            'reference' => $reference
        ];
    }
    public function handlePayTechWebhook($url)
    {
        $date = $this->handleDate($url);
        $amount = $this->handleAmount($url);
        $reference = $this->handleReference($url);
        $metaData = $this->handleMetaData($url);

        return [
            'date' => $date,
            'amount' => $amount,
            'reference' => $reference,
            'meta_data' => $metaData
        ];
    }
    public function handleDate($url)
    {
        // extract the date from the webhook
        return Str::contains($url, '#')
            ? substr($url, 0, 8)
            : substr($url, -8);
    }
    public function handleAmount($url)
    {
        // extract the amount pos from the webhook and then minus it from the index of the date
        $pos = strpos($url, '#', 8);
        if ($pos === false) {
            return Str::of($url)->before('//');
        }
        $amount = substr($url, 8, $pos - 8);
        return $amount;
    }
    public function handleReference($url)
    {
        //exctract the reference from the webhook by using the between
        $seperator = Str::contains($url, '#') ? '#' : '//'; 
        $reference = Str::of($url)->between($seperator,$seperator);
        return $reference;
    }
    public function handleMetaData($url)
    {
        // extract the meta data from the webhook by using the after
        $metaData = Str::of($url)->afterLast('#');
        $parts = explode('/', $metaData);
        $result = [];
        foreach (array_chunk($parts, 2) as $key => $chunk) {
            $result[$chunk[0]] = $chunk[1];
        }
        return $result;
    }
}
    