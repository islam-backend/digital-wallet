<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('/v1')->group(function () {
    Route::post('/webhook', [\App\Http\Controllers\WebhookController::class, 'receiveWebhook']);
    Route::get('/webhook/{id}', [\App\Http\Controllers\WebhookController::class, 'getwebhookById']);
    Route::get('/webhook', [\App\Http\Controllers\WebhookController::class, 'getwebhooks']);
    Route::get('/transactions', [\App\Http\Controllers\TransactionController::class, 'getTransactions']);
    Route::get('/generate-xml/{webhookId}', [\App\Http\Controllers\WebhookController::class, 'generateXml']);
});
