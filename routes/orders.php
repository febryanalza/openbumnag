<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Public order routes (keranjang & pelacakan bisa diakses semua)
Route::prefix('order')->name('orders.')->group(function () {
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
    Route::post('/add-to-cart/{catalog}', [OrderController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/update-cart', [OrderController::class, 'updateCart'])->name('update-cart');
    Route::delete('/remove-from-cart/{cartKey}', [OrderController::class, 'removeFromCart'])->name('remove-from-cart');

    // Fitur Pelacakan Pesanan Publik (ala Shopee Tracking)
    Route::get('/track', [OrderController::class, 'trackForm'])->name('track');
    Route::post('/track', [OrderController::class, 'trackSearch'])->name('track.search');
    Route::get('/track/{orderNumber}', [OrderController::class, 'trackDetail'])->name('track.detail');

    // Midtrans callbacks (tidak perlu auth - dipanggil dari redirect Midtrans)
    Route::get('/finish/{orderId}', [OrderController::class, 'finish'])->name('finish');
    Route::get('/unfinish/{orderId}', [OrderController::class, 'unfinish'])->name('unfinish');
    Route::get('/error/{orderId}', [OrderController::class, 'error'])->name('error');
});

// Protected order routes (hanya untuk user yang sudah login)
// PENTING: route spesifik ini HARUS didaftarkan sebelum wildcard '/{orderId}' di bawah,
// jika tidak '/order/checkout' atau '/order/my-orders' akan tertangkap oleh route show('...') dan 404.
Route::prefix('order')->name('orders.')->middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/create', [OrderController::class, 'createOrder'])->name('create');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
    Route::post('/{orderId}/confirm-received', [OrderController::class, 'confirmReceived'])->name('confirm-received');
});

// View order (WILDCARD - harus paling akhir di antara semua GET /order/*)
Route::prefix('order')->name('orders.')->group(function () {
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
