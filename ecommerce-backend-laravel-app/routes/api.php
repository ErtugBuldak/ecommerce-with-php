<?php

declare(strict_types=1);

use App\Http\Controllers\Api\CartItemController;
use App\Http\Controllers\Api\DeliveryOptionController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentSummaryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::get('/delivery-options', [DeliveryOptionController::class, 'index']);

Route::middleware('resolve.guest')->group(function (): void {
    Route::get('/cart-items', [CartItemController::class, 'index']);
    Route::post('/cart-items', [CartItemController::class, 'store']);
    Route::put('/cart-items/{productId}', [CartItemController::class, 'update']);
    Route::delete('/cart-items/{productId}', [CartItemController::class, 'destroy']);

    Route::get('/payment-summary', [PaymentSummaryController::class, 'show']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{orderId}', [OrderController::class, 'show']);
});
