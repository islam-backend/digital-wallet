<?php

namespace App\Application\Payment\DTOs;

final readonly class WebhookDTO 
{
    public function __construct(
        public string $url
    )
    {}

}
