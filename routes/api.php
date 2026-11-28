<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/webhook', [\App\Http\Controllers\WebhookController::class, 'receiveWebhook']);
Route::get('/webhook/{id}', [\App\Http\Controllers\WebhookController::class, 'getwebhookById']);
