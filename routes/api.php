<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\BotController;
use Illuminate\Support\Facades\Route;

Route::post('/telegraph/webhook', [BotController::class, 'handler'])
    //->middleware(config('telegraph.webhook.middleware', []))
    ->name('telegraph.webhook');

Route::post('/ping', function () {
    return 'pong';
});
Route::prefix('/bot')->group(function () {
    Route::prefix('/content')->group(function () {
        Route::post('/get', [ApiController::class, 'getContent']);
        Route::post('/random', [ApiController::class, 'getRandom']);
    });
    Route::prefix('/user')->group(function () {
        Route::post('/get', [ApiController::class, 'getUser']);
    });
    Route::prefix('/payment')->group(function () {
        Route::post('/invoice', [ApiController::class, 'sendInvoice']);
    });
    Route::post('/verify', [ApiController::class, 'verify']);
});
