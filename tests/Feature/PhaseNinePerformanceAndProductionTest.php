<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PhaseNinePerformanceAndProductionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');
    }

    public function test_health_check_endpoint_returns_ok(): void
    {
        $response = $this->get('/up');

        $response->assertStatus(200);
    }

    public function test_route_and_config_and_view_caches_succeed_without_errors(): void
    {
        $routeCacheCode = Artisan::call('route:cache');
        $this->assertSame(0, $routeCacheCode);

        $configCacheCode = Artisan::call('config:cache');
        $this->assertSame(0, $configCacheCode);

        $viewCacheCode = Artisan::call('view:cache');
        $this->assertSame(0, $viewCacheCode);

        // Önbellekleri temizle
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');
    }

    public function test_custom_deste_optimize_and_clear_cache_commands_work(): void
    {
        $optimizeCode = Artisan::call('deste:optimize');
        $this->assertSame(0, $optimizeCode);

        $clearCode = Artisan::call('deste:clear-cache');
        $this->assertSame(0, $clearCode);
    }

    public function test_mysql_export_command_generates_valid_sql_dump(): void
    {
        $tempSqlPath = database_path('test_dump_' . uniqid() . '.sql');

        $code = Artisan::call('deste:export-sql', ['--path' => $tempSqlPath]);
        $this->assertSame(0, $code);
        $this->assertFileExists($tempSqlPath);

        $content = File::get($tempSqlPath);
        $this->assertStringContainsString('Deste Çiçekçilik', $content);
        $this->assertStringContainsString('INSERT INTO `products`', $content);
        $this->assertStringContainsString('INSERT INTO `categories`', $content);
        $this->assertStringContainsString('INSERT INTO `delivery_regions`', $content);
        $this->assertStringContainsString('101 Kırmızı Gül Buketi', $content);

        // Temizle
        File::delete($tempSqlPath);
    }

    public function test_home_page_query_efficiency_and_no_n_plus_one(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->get('/');
        $response->assertStatus(200);

        $queries = DB::getQueryLog();
        $queryCount = count($queries);

        // Ana sayfa kampanyalı, öne çıkan, kategoriler, bölgeler, yorumlar ve blog içerir.
        // Eager loading ve cache sayesinde soğuk önbellekte bile sorgu sayısı 18'in altındadır.
        $this->assertLessThanOrEqual(18, $queryCount, "Home page executed too many queries: {$queryCount}");
    }

    public function test_catalog_category_page_query_efficiency(): void
    {
        $category = Category::where('slug', 'gul-buketleri')->firstOrFail();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->get(route('catalog.category', $category->slug));
        $response->assertStatus(200);

        $queries = DB::getQueryLog();
        $queryCount = count($queries);

        // Kategori sayfası 12 ürünü, kategorileri ve sayfalamayı çeker (14'ün altında sorgu)
        $this->assertLessThanOrEqual(14, $queryCount, "Category page executed too many queries: {$queryCount}");
    }

    public function test_rate_limiting_protects_sensitive_endpoints(): void
    {
        // 1. AI Kart Notu API rate limiting (dakikada 20 istek)
        for ($i = 0; $i < 20; $i++) {
            $res = $this->postJson(route('api.card_notes.generate'), [
                'category' => 'romantik',
                'tone' => 'samimi',
            ]);
            $res->assertStatus(200);
        }

        // 21. istek 429 Too Many Requests dönmeli
        $blockedRes = $this->postJson(route('api.card_notes.generate'), [
            'category' => 'romantik',
            'tone' => 'samimi',
        ]);
        $blockedRes->assertStatus(429);
    }

    public function test_login_rate_limiting_protects_against_brute_force(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/giris', [
                'login' => 'admin@destecicekcilik.com',
                'password' => 'wrong-password',
            ]);
        }

        // 11. deneme rate limited olmalı (429)
        $response = $this->post('/giris', [
            'login' => 'admin@destecicekcilik.com',
            'password' => 'wrong-password',
        ]);
        $response->assertStatus(429);
    }

    public function test_production_deployment_files_exist_and_are_configured(): void
    {
        // 1. .env.production.example varlığı ve ayarları
        $envProdPath = base_path('.env.production.example');
        $this->assertFileExists($envProdPath);
        $envContent = File::get($envProdPath);
        $this->assertStringContainsString('APP_ENV=production', $envContent);
        $this->assertStringContainsString('APP_DEBUG=false', $envContent);
        $this->assertStringContainsString('DB_CONNECTION=mysql', $envContent);

        // 2. public/.htaccess gzip ve browser caching zırhı
        $htaccessPath = public_path('.htaccess');
        $this->assertFileExists($htaccessPath);
        $htaccessContent = File::get($htaccessPath);
        $this->assertStringContainsString('mod_deflate.c', $htaccessContent);
        $this->assertStringContainsString('mod_expires.c', $htaccessContent);
        $this->assertStringContainsString('image/webp', $htaccessContent);
        $this->assertStringContainsString('max-age=31536000', $htaccessContent);

        // 3. Canlı Hosting Kurulum Kılavuzu
        $guidePath = base_path('CANLI_HOSTING_KURULUM_KILAVUZU.md');
        $this->assertFileExists($guidePath);
        $guideContent = File::get($guidePath);
        $this->assertStringContainsString('Deste Çiçekçilik', $guideContent);
        $this->assertStringContainsString('cPanel', $guideContent);
        $this->assertStringContainsString('phpMyAdmin', $guideContent);

        // 4. PowerShell deployment script
        $packScript = base_path('package-for-hosting.ps1');
        $this->assertFileExists($packScript);
    }
}
