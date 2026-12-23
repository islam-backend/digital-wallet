<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores paytech webhook from the brief', function () {

    $line = "20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81";

    $response = $this->call(
        'POST',
        'api/v1/webhook',
        server: [
            'CONTENT_TYPE' => 'text/plain',
            'HTTP_ACCEPT'  => 'application/json',
            'Content-Length' => strlen($line),
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156.50',
    ]);
});

it('paytech with no key value pairs', function () {

    $line = "20250615156,50#202506159000001#";

    $response = $this->call(
        'POST',
        'api/v1/webhook',
        server: [
            'CONTENT_TYPE' => 'text/plain',
            'HTTP_ACCEPT'  => 'application/json',
            'Content-Length' => strlen($line),
        ],
        content: $line
    );

    $response->assertSuccessful();

    $this->assertDatabaseHas('transactions', [
        'bank' => 'Paytech',
        'reference' => '202506159000001',
        'date' => '2025-06-15',
        'amount' => '156.50',
    ]);
});

it('keeps a note that contains a slash', function () {

    $line = '20250615156,50#202506159000001#note/paid 1/2 of march/internal_reference/A462JE81';

    $response = $this->call(
        'POST',
        'api/v1/webhook',
        server: [
            'CONTENT_TYPE' => 'text/plain',
            'HTTP_ACCEPT'  => 'application/json',
            'Content-Length' => strlen($line),
        ],
        content: $line
    );

    $response->assertSuccessful();

    $tx = \DB::table('transactions')->first();
    $meta = json_decode($tx->meta_data, true);

    expect($meta['note'])->toBe('paid 1/2 of march');
});

it('malformed line', function () {

    $line = "this is a malformed line";

    $response = $this->call(
        'POST',
        'api/v1/webhook',
        server: [
            'CONTENT_TYPE' => 'text/plain',
            'HTTP_ACCEPT'  => 'application/json',
            'Content-Length' => strlen($line),
        ],
        content: $line
    );


    expect($response->status())->toBeLessThan(500);
    $this->assertDatabaseCount('transactions', 0);
});
