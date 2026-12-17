<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

// Contact Routes
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Gallery Routes
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::get('/galeri/{id}', [GalleryController::class, 'show'])->name('gallery.show');

// UMKM Routes
Route::get('/umkm/{slug}', [HomeController::class, 'umkmDetail'])->name('umkm.show');

// News Routes
Route::get('/berita', [HomeController::class, 'news'])->name('news.index');
Route::get('/berita/{slug}', [HomeController::class, 'newsDetail'])->name('news.show');
Route::get('/berita-preview/{slug}', [HomeController::class, 'newsPreview'])->name('news.preview');

// Reports Routes
Route::get('/laporan', [HomeController::class, 'reports'])->name('reports.index');
Route::get('/laporan/{slug}', [HomeController::class, 'reportDetail'])->name('reports.show');
Route::get('/laporan-preview/{slug}', [HomeController::class, 'reportPreview'])->name('reports.preview');

// Catalog Routes
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalogs.index');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalogs.show');

// Promotion Routes
Route::get('/promo', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/promo/{slug}', [PromotionController::class, 'show'])->name('promotions.show');

// Review Routes
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/reviews/{review}/helpful', [ReviewController::class, 'helpful'])->name('reviews.helpful');

// ===========================
// Authentication Routes (Publik)
// ===========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ===========================
// Merchant (Pendaftaran UMKM)
// ===========================
Route::middleware('auth')->prefix('merchant')->name('merchant.')->group(function () {
    Route::get('/daftar-umkm', [MerchantController::class, 'create'])->name('register');
    Route::post('/daftar-umkm', [MerchantController::class, 'store'])->name('store');
    Route::get('/status-umkm', [MerchantController::class, 'status'])->name('status');
});

// ===========================
// Seller Portal (Halaman Penjual)
// Khusus akun yang memiliki atau terafiliasi dengan toko tertentu
// ===========================
Route::middleware(['auth', 'seller.access'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/print', [SellerOrderController::class, 'printInvoice'])->name('orders.print');
});

// Halaman Pesanan Saya (menggantikan halaman lacak pesanan lama)
Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->middleware('auth')->name('pesanan-saya');
Route::get('/lacak-pesanan/{orderNumber?}', [OrderController::class, 'trackOrder'])->middleware('auth')->name('lacak-pesanan');

// Test Error Pages (only in local/development environment)
if (app()->environment(['local', 'development'])) {
    Route::prefix('test-errors')->group(function () {
        Route::get('/404', function () {
            abort(404);
        })->name('test.error.404');
        
        Route::get('/403', function () {
            abort(403);
        })->name('test.error.403');
        
        Route::get('/419', function () {
            abort(419);
        })->name('test.error.419');
        
        Route::get('/500', function () {
            abort(500);
        })->name('test.error.500');
        
        Route::get('/503', function () {
            abort(503);
        })->name('test.error.503');
    });
}
