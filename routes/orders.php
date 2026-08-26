<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Public order routes (keranjang bisa diakses semua)
Route::prefix('order')->name('orders.')->group(function () {
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/add-to-cart/{catalog}', [OrderController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/update-cart', [OrderController::class, 'updateCart'])->name('update-cart');
    Route::delete('/remove-from-cart/{cartKey}', [OrderController::class, 'removeFromCart'])->name('remove-from-cart');

    // Midtrans callbacks (tidak perlu auth - dipanggil dari redirect Midtrans)
    Route::get('/finish/{orderId}', [OrderController::class, 'finish'])->name('finish');
    Route::get('/unfinish/{orderId}', [OrderController::class, 'unfinish'])->name('unfinish');
    Route::get('/error/{orderId}', [OrderController::class, 'error'])->name('error');

    // View order
    Route::get('/{orderId}', [OrderController::class, 'show'])->name('show');
});

// Protected order routes (hanya untuk user yang sudah login)
Route::prefix('order')->name('orders.')->middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/create', [OrderController::class, 'createOrder'])->name('create');
});

// API Payment routes (webhook & checks)
Route::prefix('api/payment')->name('api.payment.')->group(function () {
    Route::post('/midtrans-notification', [PaymentController::class, 'midtransNotification'])->name('midtrans-notification');
    Route::post('/check-status/{orderId}', [PaymentController::class, 'checkStatus'])->name('check-status');
    Route::get('/client-key', [PaymentController::class, 'getClientKey'])->name('client-key');

    // Protected routes (require auth)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/refund/{orderId}', [PaymentController::class, 'refund'])->name('refund');
    });
});
