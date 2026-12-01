<?php

use App\Http\Controllers\Admin\AutomationController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\CustomBouquetItemController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BatchPriceController;
use App\Http\Controllers\Admin\DeliveryRegionController;
use App\Http\Controllers\Admin\DeliveryTimeSlotController;
use App\Http\Controllers\Admin\FeatureFlagController;
use App\Http\Controllers\Admin\HomepageController as AdminHomepageController;
use App\Http\Controllers\Admin\LegalController as AdminLegalController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Api\AiCardNoteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Craftsman\WorkshopController;
use App\Http\Controllers\CustomBouquetController;
use App\Http\Controllers\Customer\AccountController;
use App\Http\Controllers\DigitalCardController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\SeoRegionController;
use Illuminate\Support\Facades\Route;

// Vitrin & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tum-urunler', [CatalogController::class, 'all'])->name('catalog.all');
Route::get('/kategori/{slug}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/cicek/{slug}', [CatalogController::class, 'product'])->name('catalog.product');
Route::get('/ara', [CatalogController::class, 'search'])->name('catalog.search');

// Aksaray Bölge SEO Sayfaları (Faz 8)
Route::get('/cicek-gonder/{slug}', [SeoRegionController::class, 'show'])->name('seo.region');

// Blog & Çiçek Bakım Rehberi (Faz 8)
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Google Merchant XML & Dinamik Sitemap (Faz 8)
Route::get('/feeds/google-merchant.xml', [FeedController::class, 'googleMerchant'])->name('feed.google_merchant');
Route::get('/google-merchant.xml', [FeedController::class, 'googleMerchant']);
Route::get('/sitemap.xml', [FeedController::class, 'sitemap'])->name('feed.sitemap');

// Çiçekçilik Hukuk & KVKK Sayfaları (Faz 8)
Route::get('/mesafeli-satis-sozlesmesi', [LegalController::class, 'distanceSales'])->name('legal.distance_sales');
Route::get('/on-bilgilendirme-formu', [LegalController::class, 'preInformation'])->name('legal.pre_information');
Route::get('/kvkk-aydinlatma-metni', [LegalController::class, 'kvkk'])->name('legal.kvkk');
Route::get('/teslimat-ve-iade', [LegalController::class, 'deliveryReturns'])->name('legal.delivery_returns');
Route::get('/iletisim', [LegalController::class, 'contact'])->name('legal.contact');

// Yenilikçi Modüller (Faz 7 - Feature Flag'li)
Route::get('/kart/{token}', [DigitalCardController::class, 'show'])->name('digital_card.show');
Route::get('/kendi-buketini-tasarla', [CustomBouquetController::class, 'index'])->name('custom_bouquet.index');
Route::post('/kendi-buketini-tasarla', [CustomBouquetController::class, 'addToCart'])->name('custom_bouquet.store');
Route::post('/api/card-notes/generate', [AiCardNoteController::class, 'generate'])
    ->middleware('throttle:20,1')
    ->name('api.card_notes.generate');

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
Route::post('/siparis', [CheckoutController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('checkout.store');
Route::get('/siparis/basarili/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/siparis/takip/{orderNumber?}', [CheckoutController::class, 'track'])->name('checkout.track');
Route::get('/siparis/gorsel/{orderNumber}', [CheckoutController::class, 'proofImage'])->name('order.proof_image');
Route::get('/siparis/onay/{orderNumber}', [CheckoutController::class, 'photoApproval'])->name('checkout.approval');
Route::post('/siparis/onay/{orderNumber}', [CheckoutController::class, 'processPhotoApproval'])->name('checkout.approval.process');
Route::get('/odeme/paytr/{orderNumber}', [CheckoutController::class, 'paytrIframe'])->name('checkout.paytr.iframe');
Route::post('/odeme/paytr/callback', [CheckoutController::class, 'paytrCallback'])->name('checkout.paytr.callback');

// Kimlik Doğrulama
Route::middleware('guest')->group(function () {
    Route::get('/giris', [LoginController::class, 'create'])->name('login');
    Route::post('/giris', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');
    Route::get('/kayit', [RegisterController::class, 'create'])->name('register');
    Route::post('/kayit', [RegisterController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');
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
        Route::post('/{order}/deliver', [WorkshopController::class, 'markDelivered'])->name('deliver');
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
        Route::post('products/reorder', [ProductController::class, 'reorder'])->name('products.reorder');
        Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('product-images/{image}', [ProductController::class, 'deleteImage'])->name('product-images.destroy');
        Route::post('product-images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('product-images.primary');
        Route::resource('products', ProductController::class);

        // Kendi Buketini Tasarla Bileşenleri (Mezat Stoğu & Dal Fiyatı)
        Route::get('custom-bouquet', [CustomBouquetItemController::class, 'index'])->name('custom_bouquet.index');
        Route::post('custom-bouquet/min-stems', [CustomBouquetItemController::class, 'updateMinStems'])->name('custom_bouquet.min_stems');
        Route::post('custom-bouquet', [CustomBouquetItemController::class, 'store'])->name('custom_bouquet.store');
        Route::put('custom-bouquet/{item}', [CustomBouquetItemController::class, 'update'])->name('custom_bouquet.update');
        Route::patch('custom-bouquet/{item}/toggle', [CustomBouquetItemController::class, 'toggle'])->name('custom_bouquet.toggle');
        Route::delete('custom-bouquet/{item}', [CustomBouquetItemController::class, 'destroy'])->name('custom_bouquet.destroy');

        // Aksaray Teslimat Bölgeleri
        Route::patch('regions/{region}/toggle', [DeliveryRegionController::class, 'toggle'])->name('regions.toggle');
        Route::resource('regions', DeliveryRegionController::class);

        // Teslimat Saat Dilimleri
        Route::patch('slots/{slot}/toggle', [DeliveryTimeSlotController::class, 'toggle'])->name('slots.toggle');
        Route::resource('slots', DeliveryTimeSlotController::class);

        // Siparişler & A4 Baskı Motoru
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::delete('orders/bulk-destroy', [OrderController::class, 'bulkDestroy'])->name('orders.bulk_destroy');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/proof', [OrderController::class, 'uploadProof'])->name('orders.proof');
        Route::get('orders/{order}/print-a4', [OrderController::class, 'printA4'])->name('orders.print_a4');
        Route::get('orders-bulk-print', [OrderController::class, 'bulkPrint'])->name('orders.bulk_print');

        // Müşteriler & Üyeler
        Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::patch('customers/{customer}/toggle', [AdminCustomerController::class, 'toggle'])->name('customers.toggle');
        Route::delete('customers/{customer}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

        // Özel Gün Toplu Fiyatlandırma & Snapshot Rollback Motoru
        Route::get('prices', [BatchPriceController::class, 'index'])->name('prices.index');
        Route::post('prices', [BatchPriceController::class, 'store'])->name('prices.store');
        Route::post('prices/{snapshot}/rollback', [BatchPriceController::class, 'rollback'])->name('prices.rollback');

        // Ayarlar, Sözleşmeler, Ödeme, WhatsApp & SMS Otomasyon
        Route::get('automations', [AutomationController::class, 'index'])->name('automations.index');
        Route::post('automations', [AutomationController::class, 'store'])->name('automations.store');
        Route::post('automations/test-paytr', [AutomationController::class, 'testPaytr'])->name('automations.test_paytr');
        Route::post('automations/test-whatsapp', [AutomationController::class, 'testWhatsApp'])->name('automations.test_whatsapp');
        Route::post('automations/test-sms', [AutomationController::class, 'testSms'])->name('automations.test_sms');
        Route::get('legal', [AdminLegalController::class, 'index'])->name('legal.index');
        Route::post('legal', [AdminLegalController::class, 'store'])->name('legal.store');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');
        Route::get('feature-flags', [FeatureFlagController::class, 'index'])->name('feature-flags.index');
        Route::post('feature-flags/{flag}/toggle', [FeatureFlagController::class, 'toggle'])->name('feature-flags.toggle');

        // Ana Sayfa & Banner Yönetimi
        Route::get('homepage', [AdminHomepageController::class, 'index'])->name('homepage.index');
        Route::post('homepage', [AdminHomepageController::class, 'store'])->name('homepage.store');

        // Müşteri Yorumları (Faz 8)
        Route::post('reviews/sync-google', [AdminReviewController::class, 'syncGoogle'])->name('reviews.sync_google');
        Route::patch('reviews/{review}/toggle', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::resource('reviews', AdminReviewController::class)->only(['index', 'store', 'destroy']);

        // Blog & Rehber Yönetimi (Faz 8)
        Route::patch('blog/{blog}/toggle', [AdminBlogController::class, 'toggle'])->name('blog.toggle');
        Route::resource('blog', AdminBlogController::class);
    });

// Güvenli Storage Fallback Rotası (Cenuta / cPanel / Apache Symlink garantisi)
Route::get('/storage/{folder}/{file}', function (string $folder, string $file) {
    if (str_contains($folder, '..') || str_contains($file, '..')) {
        abort(403);
    }

    $path = storage_path("app/public/{$folder}/{$file}");
    if (file_exists($path)) {
        return response()->file($path, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    abort(404);
})->where('file', '.*')->name('storage.fallback');

// Doğrudan /proofs/{file} istekleri için de köprü garantisi (Eski veya doğrudan yollar)
Route::get('/proofs/{file}', function (string $file) {
    if (str_contains($file, '..')) {
        abort(403);
    }
    $path = storage_path("app/public/proofs/{$file}");
    if (file_exists($path)) {
        return response()->file($path, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
    return redirect('/storage/proofs/' . $file);
});
