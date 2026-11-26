<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryRegion;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\CatalogFoundationSeeder;
use Database\Seeders\CoreFoundationSeeder;
use Database\Seeders\RealCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseEightCatalogSeoLegalTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            CoreFoundationSeeder::class,
            CatalogFoundationSeeder::class,
            RealCatalogSeeder::class,
        ]);

        $this->admin = User::where('role', UserRole::Admin)->first();
        $this->customer = User::create([
            'name' => 'Müşteri Test',
            'phone' => '05559876543',
            'email' => 'musteri@example.com',
            'password' => 'Musteri123!',
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);
    }

    public function test_real_catalog_products_and_webp_images_are_seeded_and_active(): void
    {
        $this->assertGreaterThanOrEqual(18, Product::count());

        $product = Product::where('slug', '101-kirmizi-gul-buketi-ozel-tasarim')->first();
        $this->assertNotNull($product);
        $this->assertTrue($product->is_active);
        $this->assertEquals(2450.00, $product->effective_price);
        $this->assertNotNull($product->primaryImage());
        $this->assertStringContainsString('.webp', $product->primaryImage()->card_path);
        $this->assertNotEmpty($product->variants);
    }

    public function test_storefront_home_displays_campaign_and_featured_products_and_reviews(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('101 Kırmızı Gül Buketi');
        $response->assertSee('Google Puanımız: 4.9');
        $response->assertSee("Aksaray'ın Güvenini Kazanan Çiçekçi", false);
        $response->assertSee('Ustasından Çiçek Tavsiyeleri');
    }

    public function test_category_page_renders_products_with_webp_and_badges(): void
    {
        $response = $this->get(route('catalog.category', 'gul-buketleri'));

        $response->assertStatus(200);
        $response->assertSee('Gül Buketleri');
        $response->assertSee('101 Kırmızı Gül Buketi');
        $response->assertSee('51 Kırmızı Gül Buketi');
    }

    public function test_product_detail_page_renders_with_variants_and_care_tips(): void
    {
        $response = $this->get(route('catalog.product', '101-kirmizi-gul-buketi-ozel-tasarim'));

        $response->assertStatus(200);
        $response->assertSee('101 Kırmızı Gül Buketi (Özel Tasarım)');
        $response->assertSee('Ustanın Bakım Tavsiyesi');
        $response->assertSee('WhatsApp ile Hızlı Sipariş Ver');
        $response->assertSee('Aksaray İçi Aynı Gün Teslimat');
    }

    public function test_aksaray_seo_region_pages_render_with_local_business_schema(): void
    {
        $response = $this->get(route('seo.region', 'aksaray-merkez'));

        $response->assertStatus(200);
        $response->assertSee('Aksaray Merkez Çiçek Siparişi');
        $response->assertSee('FlowerStore');
        $response->assertSee('38.3687');
        $response->assertSee('Ücretsiz Teslimat');

        $invalidResponse = $this->get(route('seo.region', 'olmayan-ilce'));
        $invalidResponse->assertStatus(404);
    }

    public function test_blog_index_and_detail_pages_render_and_increment_views(): void
    {
        $indexResponse = $this->get(route('blog.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Çiçek Bakım Rehberi & Yaşam');
        $indexResponse->assertSee('Güllerin Ömrünü Uzatmanın 5 Altın Kuralı');

        $post = BlogPost::where('slug', 'gullerin-omrunu-uzatmanin-5-altin-kurali')->first();
        $this->assertNotNull($post);
        $initialViews = $post->view_count;

        $detailResponse = $this->get(route('blog.show', $post->slug));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($post->title);
        $detailResponse->assertSee('Yunus Kargın');
        $detailResponse->assertSee('"@type": "Article"', false);

        $this->assertEquals($initialViews + 1, $post->fresh()->view_count);
    }

    public function test_google_merchant_xml_feed_returns_valid_xml(): void
    {
        $response = $this->get(route('feed.google_merchant'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">', $content);
        $this->assertStringContainsString('<g:title><![CDATA[101 Kırmızı Gül Buketi', $content);
        $this->assertStringContainsString('<g:condition>new</g:condition>', $content);
        $this->assertStringContainsString('<g:brand>Deste Çiçekçilik</g:brand>', $content);
        $this->assertStringContainsString('TRY', $content);
    }

    public function test_sitemap_xml_returns_valid_urlset(): void
    {
        $response = $this->get(route('feed.sitemap'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $content);
        $this->assertStringContainsString('mesafeli-satis-sozlesmesi', $content);
        $this->assertStringContainsString('cicek-gonder/aksaray-merkez', $content);
        $this->assertStringContainsString('gullerin-omrunu-uzatmanin-5-altin-kurali', $content);
    }

    public function test_legal_and_contact_pages_render_correctly(): void
    {
        $distanceSales = $this->get(route('legal.distance_sales'));
        $distanceSales->assertStatus(200);
        $distanceSales->assertSee('6502');
        $distanceSales->assertSee('15/ç');
        $distanceSales->assertSee('Deste Çiçekçilik (Yunus Kargın)');

        $preInfo = $this->get(route('legal.pre_information'));
        $preInfo->assertStatus(200);
        $preInfo->assertSee('Ön Bilgilendirme Formu');

        $kvkk = $this->get(route('legal.kvkk'));
        $kvkk->assertStatus(200);
        $kvkk->assertSee('6698');

        $delivery = $this->get(route('legal.delivery_returns'));
        $delivery->assertStatus(200);
        $delivery->assertSee('08:30 – 22:00');

        $contact = $this->get(route('legal.contact'));
        $contact->assertStatus(200);
        $contact->assertSee('0541 215 84 12');
        $contact->assertSee('Taşpazar Mah. Atatürk Bulvarı');
    }

    public function test_admin_can_manage_reviews_and_blog_posts(): void
    {
        // Misafir admin paneline erişemez
        $this->get(route('admin.reviews.index'))->assertRedirect(route('login'));
        $this->get(route('admin.blog.index'))->assertRedirect(route('login'));

        // Normal müşteri admin paneline erişemez
        $this->actingAs($this->customer)->get(route('admin.reviews.index'))->assertStatus(403);

        // Admin erişebilir
        $this->actingAs($this->admin);

        $reviewsIndex = $this->get(route('admin.reviews.index'));
        $reviewsIndex->assertStatus(200);
        $reviewsIndex->assertSee('Müşteri & Google Yorum Yönetimi');

        // Yorum oluşturma
        $createReviewResponse = $this->post(route('admin.reviews.store'), [
            'customer_name' => 'Tolga Kaya',
            'rating' => 5,
            'comment' => 'Harika bir çiçekti, çok teşekkürler.',
            'district' => 'Taşpazar',
            'source' => 'google',
            'is_verified' => 1,
        ]);
        $createReviewResponse->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseHas('reviews', ['customer_name' => 'Tolga Kaya']);

        // Yorum durumu değiştirme
        $review = Review::where('customer_name', 'Tolga Kaya')->first();
        $this->patch(route('admin.reviews.toggle', $review));
        $this->assertFalse($review->fresh()->is_active);

        // Blog listeleme, oluşturma ve görsel yükleme
        Storage::fake('public');

        $blogIndex = $this->get(route('admin.blog.index'));
        $blogIndex->assertStatus(200);

        $fakeImage = UploadedFile::fake()->image('aksaray_cicek.jpg', 600, 400);

        $createBlogResponse = $this->post(route('admin.blog.store'), [
            'title' => 'Aksaray Çiçek Bakımı Özel Tüyoları',
            'category' => 'Bakım Rehberi',
            'summary' => 'Aksaray iklimine özel çiçek bakım tüyoları.',
            'content' => 'Aksaray kışında evdeki salon çiçeklerinizi kaloriferden uzak tutunuz.',
            'read_time' => '3 dk',
            'image' => $fakeImage,
            'is_published' => 1,
        ]);
        $createBlogResponse->assertRedirect(route('admin.blog.index'));
        $this->assertDatabaseHas('blog_posts', ['title' => 'Aksaray Çiçek Bakımı Özel Tüyoları']);

        $newPost = BlogPost::where('title', 'Aksaray Çiçek Bakımı Özel Tüyoları')->first();
        $this->assertNotNull($newPost->image_url);
        $this->assertStringStartsWith('storage/blog/', $newPost->image_url);

        // Edit sayfası ve görsel güncelleme
        $editResponse = $this->get(route('admin.blog.edit', $newPost));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('Kapak Görseli');

        // Görseli güncelleme (yeni dosya ile)
        $updatedFakeImage = UploadedFile::fake()->image('aksaray_yeni.webp', 800, 600);
        $updateResponse = $this->put(route('admin.blog.update', $newPost), [
            'title' => 'Aksaray Çiçek Bakımı Özel Tüyoları (Güncel)',
            'category' => 'Bakım Rehberi',
            'summary' => 'Güncellenmiş özet.',
            'content' => 'Güncellenmiş içerik metni.',
            'read_time' => '4 dk',
            'image' => $updatedFakeImage,
            'is_published' => 1,
        ]);
        $updateResponse->assertRedirect(route('admin.blog.index'));
        $this->assertEquals('Aksaray Çiçek Bakımı Özel Tüyoları (Güncel)', $newPost->fresh()->title);

        // Görseli kaldırma testi
        $removeImageResponse = $this->put(route('admin.blog.update', $newPost), [
            'title' => 'Aksaray Çiçek Bakımı Özel Tüyoları (Güncel)',
            'category' => 'Bakım Rehberi',
            'summary' => 'Güncellenmiş özet.',
            'content' => 'Güncellenmiş içerik metni.',
            'read_time' => '4 dk',
            'remove_image' => 1,
            'is_published' => 1,
        ]);
        $removeImageResponse->assertRedirect(route('admin.blog.index'));
        $this->assertNull($newPost->fresh()->image_url);
    }
}
