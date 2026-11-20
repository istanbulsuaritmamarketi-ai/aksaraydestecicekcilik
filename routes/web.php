<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BatchPriceController;
use App\Http\Controllers\Admin\DeliveryRegionController;
use App\Http\Controllers\Admin\DeliveryTimeSlotController;
use App\Http\Controllers\Admin\FeatureFlagController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Api\AiCardNoteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Craftsman\WorkshopController;
use App\Http\Controllers\CustomBouquetController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\DigitalCardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Vitrin & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori/{slug}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/cicek/{slug}', [CatalogController::class, 'product'])->name('catalog.product');
Route::get('/ara', [CatalogController::class, 'search'])->name('catalog.search');

// Yenilikçi Modüller (Faz 7 - Feature Flag'li)
Route::get('/kart/{token}', [DigitalCardController::class, 'show'])->name('digital_card.show');
Route::get('/kendi-buketini-tasarla', [CustomBouquetController::class, 'index'])->name('custom_bouquet.index');
Route::post('/kendi-buketini-tasarla', [CustomBouquetController::class, 'addToCart'])->name('custom_bouquet.store');
Route::post('/api/card-notes/generate', [AiCardNoteController::class, 'generate'])->name('api.card_notes.generate');

// Sepet & Aksaray Teslimat & Kart Notu
Route::prefix('sepet')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/ekle', [CartController::class, 'store'])->name('store');
    Route::patch('/adet/{key}', [CartController::class, 'update'])->name('update');
    Route::delete('/sil/{key}', [CartController::class, 'destroy'])->name('destroy');
    Route::post('/teslimat', [CartController::class, 'updateDelivery'])->name('delivery');
    Route::post('/not', [CartController::class, 'updateNote'])->name('note');
    Route::post('/temizle', [CartController::class, 'clear'])->name('clear');
});

// Sipariş Tamamlama & Ödeme (Misafir / Üye)
Route::get('/siparis', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/siparis', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/siparis/basarili/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/siparis/takip/{orderNumber?}', [CheckoutController::class, 'track'])->name('checkout.track');
Route::get('/siparis/onay/{orderNumber}', [CheckoutController::class, 'photoApproval'])->name('checkout.approval');
Route::post('/siparis/onay/{orderNumber}', [CheckoutController::class, 'processPhotoApproval'])->name('checkout.approval.process');
Route::post('/odeme/paytr/callback', [CheckoutController::class, 'paytrCallback'])->name('checkout.paytr.callback');

// Kimlik Doğrulama
Route::middleware('guest')->group(function () {
    Route::get('/giris', [LoginController::class, 'create'])->name('login');
    Route::post('/giris', [LoginController::class, 'store'])->name('login.store');
    Route::get('/kayit', [RegisterController::class, 'create'])->name('register');
    Route::post('/kayit', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/cikis', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Müşteri Portalı
Route::middleware(['auth', 'role:customer,admin'])->group(function () {
    Route::get('/hesabim', [AccountController::class, 'index'])->name('customer.account');
});

// Usta KDS Ekranı (Admin & Atölye Ustası)
Route::middleware(['auth', 'role:admin,craftsman'])
    ->prefix('usta')
    ->name('craftsman.')
    ->group(function () {
        Route::get('/', [WorkshopController::class, 'index'])->name('index');
        Route::get('/api/poll', [WorkshopController::class, 'poll'])->name('poll');
        Route::post('/{order}/start', [WorkshopController::class, 'startPreparing'])->name('start');
        Route::post('/{order}/proof', [WorkshopController::class, 'uploadProof'])->name('proof');
        Route::post('/{order}/dispatch', [WorkshopController::class, 'dispatchToCourier'])->name('dispatch');
    });

// Yönetim Paneli (Sadece Admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Kategoriler
        Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
        Route::resource('categories', CategoryController::class);

        // Ürünler & Galeri
        Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('product-images/{image}', [ProductController::class, 'deleteImage'])->name('product-images.destroy');
        Route::post('product-images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('product-images.primary');
        Route::resource('products', ProductController::class);

        // Aksaray Teslimat Bölgeleri
        Route::patch('regions/{region}/toggle', [DeliveryRegionController::class, 'toggle'])->name('regions.toggle');
        Route::resource('regions', DeliveryRegionController::class);

        // Teslimat Saat Dilimleri
        Route::patch('slots/{slot}/toggle', [DeliveryTimeSlotController::class, 'toggle'])->name('slots.toggle');
        Route::resource('slots', DeliveryTimeSlotController::class);

        // Siparişler & A4 Baskı Motoru
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/proof', [OrderController::class, 'uploadProof'])->name('orders.proof');
        Route::get('orders/{order}/print-a4', [OrderController::class, 'printA4'])->name('orders.print_a4');

        // Özel Gün Toplu Fiyatlandırma & Snapshot Rollback Motoru
        Route::get('prices', [BatchPriceController::class, 'index'])->name('prices.index');
        Route::post('prices', [BatchPriceController::class, 'store'])->name('prices.store');
        Route::post('prices/{snapshot}/rollback', [BatchPriceController::class, 'rollback'])->name('prices.rollback');

        // Ayarlar & Feature Flags
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');
        Route::get('feature-flags', [FeatureFlagController::class, 'index'])->name('feature-flags.index');
        Route::post('feature-flags/{flag}/toggle', [FeatureFlagController::class, 'toggle'])->name('feature-flags.toggle');
    });

// Güvenli Storage Fallback Rotası (Windows / Local / Apache Symlink garantisi)
Route::get('/storage/{folder}/{file}', function (string $folder, string $file) {
    $allowedFolders = ['products', 'categories', 'avatars', 'general', 'proofs'];
    if (! in_array($folder, $allowedFolders, true)) {
        abort(404);
    }

    $path = storage_path("app/public/{$folder}/{$file}");
    if (file_exists($path)) {
        return response()->file($path);
    }

    abort(404);
})->where('file', '.*')->name('storage.fallback');
