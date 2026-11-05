<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Order routes (semua dalam satu prefix group agar urutan route terjaga)
Route::prefix('order')->name('orders.')->group(function () {
    // --- Public routes ---
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/add-to-cart/{catalog}', [OrderController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/update-cart', [OrderController::class, 'updateCart'])->name('update-cart');
    Route::delete('/remove-from-cart/{cartKey}', [OrderController::class, 'removeFromCart'])->name('remove-from-cart');

    // --- Public tracking route (HARUS sebelum wildcard) ---
    Route::get('/track/{orderNumber?}', [OrderController::class, 'trackOrder'])->name('track');

    // --- Protected routes (HARUS sebelum wildcard /{orderId}) ---
    // Route statis spesifik harus didefinisikan SEBELUM wildcard agar tidak tertangkap duluan
    Route::middleware('auth')->group(function () {
        Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
        Route::post('/my-orders/{order}/confirm-received', [OrderController::class, 'confirmReceived'])->name('confirm-received');
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/create', [OrderController::class, 'createOrder'])->name('create');
    });

    // --- Midtrans callbacks (tidak perlu auth - dipanggil dari redirect Midtrans) ---
    Route::get('/finish/{orderId}', [OrderController::class, 'finish'])->name('finish');
    Route::get('/unfinish/{orderId}', [OrderController::class, 'unfinish'])->name('unfinish');
    Route::get('/error/{orderId}', [OrderController::class, 'error'])->name('error');

    // --- Wildcard (HARUS paling bawah) ---
    Route::get('/{orderId}', [OrderController::class, 'show'])->name('show');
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
