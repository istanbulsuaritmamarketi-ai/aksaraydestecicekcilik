<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\CustomBouquetItem;
use App\Models\DeliveryRegion;
use App\Models\DeliveryTimeSlot;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $craftsmanUser;
    private User $customerUser;
    private Category $sampleCategory;
    private Product $sampleProduct;
    private Order $sampleOrder;
    private BlogPost $sampleBlogPost;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->adminUser = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->adminUser->update(['is_active' => true]);

        $this->craftsmanUser = User::where('role', 'craftsman')->first() ?? User::factory()->create(['role' => 'craftsman', 'is_active' => true]);
        $this->craftsmanUser->update(['is_active' => true]);

        $this->customerUser = User::where('role', 'customer')->first() ?? User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $this->customerUser->update(['is_active' => true]);

        $this->sampleCategory = Category::first() ?? Category::create([
            'name' => 'Güller',
            'slug' => 'guller',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->sampleProduct = Product::first() ?? Product::create([
            'category_id' => $this->sampleCategory->id,
            'name' => 'Kırmızı Gül Buketi',
            'slug' => 'kirmizi-gul-buketi',
            'price' => 750,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $region = DeliveryRegion::first() ?? DeliveryRegion::create([
            'name' => 'Aksaray Merkez',
            'delivery_fee' => 0,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $slot = DeliveryTimeSlot::first() ?? DeliveryTimeSlot::create([
            'start_time' => '09:00',
            'end_time' => '12:00',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->sampleOrder = Order::create([
            'order_number' => 'DST-AUDIT-001',
            'customer_name' => 'Ahmet Yılmaz',
            'customer_phone' => '05551234567',
            'customer_email' => 'ahmet@example.com',
            'recipient_name' => 'Ayşe Yılmaz',
            'recipient_phone' => '05559876543',
            'delivery_address' => 'Ereğlikapı Mah. 1420. Sok. No:5/2 Aksaray',
            'delivery_district' => 'Aksaray Merkez',
            'delivery_date' => now()->addDay()->toDateString(),
            'delivery_time_slot' => '09:00 - 12:00',
            'delivery_region_id' => $region->id,
            'delivery_time_slot_id' => $slot->id,
            'card_note' => 'Yeni yaşın kutlu olsun!',
            'card_sender_name' => 'Ahmet',
            'status' => OrderStatus::PhotoReview,
            'payment_method' => PaymentMethod::BankTransfer,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 750,
            'delivery_fee' => 0,
            'total_amount' => 750,
            'approval_token' => 'test-approval-token-audit',
            'digital_card_token' => 'test-digital-card-token',
        ]);

        OrderItem::create([
            'order_id' => $this->sampleOrder->id,
            'product_id' => $this->sampleProduct->id,
            'product_name' => $this->sampleProduct->name,
            'unit_price' => 750,
            'quantity' => 1,
            'line_total' => 750,
        ]);

        $this->sampleBlogPost = BlogPost::first() ?? BlogPost::create([
            'title' => 'Gül Bakım Rehberi',
            'slug' => 'gul-bakim-rehberi',
            'content' => 'Vazoda güllerin ömrünü uzatmak için saplarını çapraz kesin.',
            'summary' => 'Güllerin vazoda taze kalması için püf noktalar.',
            'is_published' => true,
        ]);
    }

    public function test_storefront_homepage_renders_successfully(): void
    {
        $response = $this->get(route('home'));
        $response->assertOk();
        $response->assertSee('Deste Çiçekçilik');
        $response->assertSee("WhatsApp'tan Ulaş", false);
    }

    public function test_custom_bouquet_builder_page_renders_successfully(): void
    {
        $response = $this->get(route('custom_bouquet.index'));
        $response->assertOk();
        $response->assertSee('Kendi Buketini Tasarla');
        $response->assertSee('dal');
    }

    public function test_cart_page_renders_successfully(): void
    {
        $response = $this->get(route('cart.index'));
        $response->assertOk();
        $response->assertSee('Sepetim');
    }

    public function test_checkout_page_renders_successfully_with_item_in_cart(): void
    {
        // Add item to cart first so checkout does not redirect back to cart
        $cartService = app(CartService::class);
        $cartService->add($this->sampleProduct, null, 1);

        $response = $this->get(route('checkout.index'));
        $response->assertOk();
        $response->assertSee('Sipariş');
    }

    public function test_order_tracking_page_renders_successfully(): void
    {
        $response = $this->get(route('checkout.track'));
        $response->assertOk();
        $response->assertSee('Sipariş Takibi');

        $responseWithNumber = $this->get(route('checkout.track', ['orderNumber' => $this->sampleOrder->order_number]));
        $responseWithNumber->assertOk();
        $responseWithNumber->assertSee($this->sampleOrder->order_number);
    }

    public function test_order_success_page_renders_successfully(): void
    {
        $response = $this->get(route('checkout.success', ['orderNumber' => $this->sampleOrder->order_number, 't' => $this->sampleOrder->ensureApprovalToken()]));
        $response->assertOk();
        $response->assertSee($this->sampleOrder->order_number);
    }

    public function test_photo_approval_page_renders_successfully(): void
    {
        $response = $this->get(route('checkout.approval', ['orderNumber' => $this->sampleOrder->order_number, 't' => $this->sampleOrder->ensureApprovalToken()]));
        $response->assertOk();
        $response->assertSee('Fotoğraf Onayı');
    }

    public function test_catalog_category_and_product_pages_render_successfully(): void
    {
        $catResponse = $this->get(route('catalog.category', ['slug' => $this->sampleCategory->slug]));
        $catResponse->assertOk();
        $catResponse->assertSee($this->sampleCategory->name);

        $prodResponse = $this->get(route('catalog.product', ['slug' => $this->sampleProduct->slug]));
        $prodResponse->assertOk();
        $prodResponse->assertSee($this->sampleProduct->name);
    }

    public function test_regional_seo_pages_render_successfully(): void
    {
        $response = $this->get(route('seo.region', ['slug' => 'aksaray-merkez']));
        $response->assertOk();
        $response->assertSee('Aksaray');
    }

    public function test_blog_pages_render_successfully(): void
    {
        $blogIndex = $this->get(route('blog.index'));
        $blogIndex->assertOk();
        $blogIndex->assertSee('Çiçek Bakım');

        $blogShow = $this->get(route('blog.show', ['slug' => $this->sampleBlogPost->slug]));
        $blogShow->assertOk();
        $blogShow->assertSee($this->sampleBlogPost->title);
    }

    public function test_all_legal_pages_render_successfully(): void
    {
        $pages = [
            'legal.distance_sales' => 'Mesafeli Satış Sözleşmesi',
            'legal.pre_information' => 'Ön Bilgilendirme Formu',
            'legal.kvkk' => 'Kişisel Verilerin Korunması',
            'legal.delivery_returns' => 'Teslimat ve İade',
            'legal.contact' => 'İletişim',
        ];

        foreach ($pages as $routeName => $expectedSnippet) {
            $res = $this->get(route($routeName));
            $res->assertOk();
            $res->assertSee($expectedSnippet);
        }
    }

    public function test_auth_pages_render_successfully(): void
    {
        $loginRes = $this->get(route('login'));
        $loginRes->assertOk();

        $registerRes = $this->get(route('register'));
        $registerRes->assertOk();
    }

    public function test_customer_account_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('customer.account'));
        $response->assertOk();
        $response->assertSee('Hesabım');
    }

    public function test_craftsman_kds_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->craftsmanUser)->get(route('craftsman.index'));
        $response->assertOk();
        $response->assertSee('Atölye Ekranı');
    }

    public function test_admin_dashboard_and_all_management_pages_render_successfully(): void
    {
        $adminRoutes = [
            'admin.dashboard' => 'Operasyon Merkezi',
            'admin.orders.index' => 'Siparişler',
            'admin.categories.index' => 'Kategoriler',
            'admin.products.index' => 'Çiçek &amp; Ürünler',
            'admin.custom_bouquet.index' => 'Buket Tasarım Elemanları',
            'admin.prices.index' => 'Özel Gün Fiyatları',
            'admin.reviews.index' => 'Müşteri Yorumları',
            'admin.blog.index' => 'Bakım Rehberi',
            'admin.regions.index' => 'Teslimat Bölgeleri',
            'admin.slots.index' => 'Saat Dilimleri',
            'admin.settings.index' => 'Site &amp; Mağaza Ayarları',
            'admin.feature-flags.index' => 'Modül Aç / Kapa',
        ];

        foreach ($adminRoutes as $routeName => $snippet) {
            $response = $this->actingAs($this->adminUser)->get(route($routeName));
            $response->assertOk();
            $response->assertSee($snippet, false);
        }

        // Test Order Detail & A4 Print
        $orderShowRes = $this->actingAs($this->adminUser)->get(route('admin.orders.show', $this->sampleOrder));
        $orderShowRes->assertOk();
        $orderShowRes->assertSee($this->sampleOrder->order_number);

        $orderPrintRes = $this->actingAs($this->adminUser)->get(route('admin.orders.print_a4', $this->sampleOrder));
        $orderPrintRes->assertOk();
        $orderPrintRes->assertSee($this->sampleOrder->order_number);
    }
}
