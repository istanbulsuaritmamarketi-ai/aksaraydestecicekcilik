<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Database\Seeders\CatalogFoundationSeeder;
use Database\Seeders\CoreFoundationSeeder;
use Database\Seeders\RealCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductImageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            CoreFoundationSeeder::class,
            CatalogFoundationSeeder::class,
            RealCatalogSeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@destecicekcilik.com')->first();
        $this->category = Category::first();
    }

    public function test_admin_products_index_renders_without_broken_images(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.products.index'));

        $response->assertOk();
        $response->assertSee('Ürün Listesi');

        // Check that products render valid image sources, never empty src=""
        $products = Product::with('images')->take(5)->get();
        foreach ($products as $product) {
            $this->assertNotEmpty($product->primary_image_thumb);
            $this->assertStringNotContainsString('src=""', $response->getContent());
            $this->assertStringContainsString($product->primary_image_thumb, $response->getContent());
        }
    }

    public function test_admin_can_create_product_with_uploaded_images(): void
    {
        Storage::fake('public');

        $fakeImage1 = UploadedFile::fake()->image('gul_kirmizi_1.jpg', 800, 800);
        $fakeImage2 = UploadedFile::fake()->image('gul_kirmizi_2.png', 800, 800);

        $response = $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'name' => '101 Adet Kadife Kırmızı Gül',
            'summary' => 'En taze ithal kadife kırmızı güller.',
            'description' => 'Aksaray içi elden teslim.',
            'base_price' => 2500,
            'stock_quantity' => 15,
            'images' => [$fakeImage1, $fakeImage2],
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => '101 Adet Kadife Kırmızı Gül']);

        $product = Product::where('name', '101 Adet Kadife Kırmızı Gül')->with('images')->first();
        $this->assertNotNull($product);
        $this->assertCount(2, $product->images);

        // Verify primary image
        $primary = $product->primaryImage();
        $this->assertNotNull($primary);
        $this->assertTrue($primary->is_primary);
        $this->assertNotEmpty($primary->thumb_path);

        // Verify Product primary_image_thumb and image_url accessors
        $this->assertNotEmpty($product->primary_image_thumb);
        $this->assertStringContainsString('storage/products/', $product->primary_image_thumb);
        $this->assertNotEmpty($product->image_url);
    }

    public function test_admin_can_update_product_and_add_more_images(): void
    {
        Storage::fake('public');

        $product = Product::first();
        $this->assertNotNull($product);
        $initialCount = $product->images()->count();

        $newImage = UploadedFile::fake()->image('ekstra_foto.jpg', 600, 600);

        $response = $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'base_price' => 2000,
            'stock_quantity' => 10,
            'images' => [$newImage],
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertEquals($initialCount + 1, $product->fresh()->images()->count());
    }

    public function test_admin_can_change_primary_image_and_delete_image(): void
    {
        Storage::fake('public');

        // Create product with 2 images
        $fakeImage1 = UploadedFile::fake()->image('img1.jpg');
        $fakeImage2 = UploadedFile::fake()->image('img2.jpg');

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Test Ürün Çiçek',
            'base_price' => 500,
            'stock_quantity' => 10,
            'images' => [$fakeImage1, $fakeImage2],
        ]);

        $product = Product::where('name', 'Test Ürün Çiçek')->with('images')->first();
        $firstImg = $product->images[0];
        $secondImg = $product->images[1];

        $this->assertTrue($firstImg->is_primary);
        $this->assertFalse($secondImg->is_primary);

        // Make second image primary
        $this->actingAs($this->admin)->post(route('admin.product-images.primary', $secondImg));
        $this->assertTrue($secondImg->fresh()->is_primary);
        $this->assertFalse($firstImg->fresh()->is_primary);

        // Delete second image
        $this->actingAs($this->admin)->delete(route('admin.product-images.destroy', $secondImg));
        $this->assertDatabaseMissing('product_images', ['id' => $secondImg->id]);

        // First image should become primary again
        $this->assertTrue($firstImg->fresh()->is_primary);
    }
}
