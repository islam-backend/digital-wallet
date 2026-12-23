<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores paytech webhook from the brief', function () {

    $line = "20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81";

    $response = $this->call(
        'POST',
        'api/v1/webhook/',
        server: [
            'Content-Type' => 'plain/text',
            'Content-Length' => strlen($line),
            'HTTP_ACCEPT' => 'application/json',
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156,50',
    ]);
});

it('paytech with no key value pairs', function () {

    $line = "20250615156,50#202506159000001#";

    $response = $this->call(
        'POST',
        'api/v1/webhook/',
        server: [
            'Content-Type' => 'plain/text',
            'Content-Length' => strlen($line),
            'HTTP_ACCEPT' => 'application/json',
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156,50',
    ]);
});

it('a not contain a /', function () {

    $line = "20250615156,50#202506159000001#note/debt payment march/internal/_reference/A462JE81";

    $response = $this->call(
        'POST',
        'api/v1/webhook/',
        server: [
            'Content-Type' => 'plain/text',
            'Content-Length' => strlen($line),
            'HTTP_ACCEPT' => 'application/json',
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156,50',
    ]);
});

it('malformed line', function () {

    $line = "this is a malformed line";

    $response = $this->call(
        'POST',
        'api/v1/webhook/',
        server: [
            'Content-Type' => 'plain/text',
            'Content-Length' => strlen($line),
            'HTTP_ACCEPT' => 'application/json',
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156,50',
    ]);
});
