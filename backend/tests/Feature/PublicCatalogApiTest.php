<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);

        $living = Category::where('slug', 'phong-khach')->firstOrFail();

        Category::create([
            'parent_id' => null,
            'name' => 'Danh mục ẩn',
            'slug' => 'danh-muc-an',
            'sort_order' => 99,
            'is_active' => false,
        ]);

        Category::create([
            'parent_id' => $living->id,
            'name' => 'Danh mục con ẩn',
            'slug' => 'danh-muc-con-an',
            'sort_order' => 99,
            'is_active' => false,
        ]);

        Brand::create([
            'name' => 'Thương hiệu ẩn',
            'slug' => 'thuong-hieu-an',
            'is_active' => false,
        ]);

        Product::create([
            'category_id' => $living->id,
            'name' => 'Sản phẩm ẩn',
            'slug' => 'san-pham-an',
            'sku' => 'HIDDEN-001',
            'price' => 1000000,
            'stock' => 0,
            'is_active' => false,
        ]);
    }

    public function test_categories_index_returns_active_roots_with_active_children_sorted(): void
    {
        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.slug', 'phong-khach')
            ->assertJsonPath('data.1.slug', 'phong-ngu')
            ->assertJsonPath('data.2.slug', 'phong-an-bep')
            ->assertJsonPath('data.3.slug', 'phong-lam-viec')
            ->assertJsonPath('data.4.slug', 'den-trang-tri')
            ->assertJsonCount(2, 'data.0.children')
            ->assertJsonPath('data.0.children.0.slug', 'sofa-ghe-thu-gian')
            ->assertJsonPath('data.0.children.1.slug', 'ban-tra-ke-tivi')
            ->assertJsonMissing(['slug' => 'danh-muc-an'])
            ->assertJsonMissing(['slug' => 'danh-muc-con-an']);
    }

    public function test_categories_show_returns_category_by_slug_or_id_and_404_when_missing(): void
    {
        $this->getJson('/api/categories/phong-khach')
            ->assertOk()
            ->assertJsonPath('data.slug', 'phong-khach')
            ->assertJsonCount(2, 'data.children');

        $category = Category::where('slug', 'phong-ngu')->firstOrFail();

        $this->getJson('/api/categories/'.$category->id)
            ->assertOk()
            ->assertJsonPath('data.slug', 'phong-ngu');

        $this->getJson('/api/categories/khong-co-that')->assertNotFound();
        $this->getJson('/api/categories/danh-muc-an')->assertNotFound();
    }

    public function test_brands_index_returns_only_active_brands(): void
    {
        $response = $this->getJson('/api/brands');

        $response->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonMissing(['slug' => 'thuong-hieu-an']);
    }

    public function test_products_index_paginates_12_by_default_and_supports_custom_per_page(): void
    {
        $page1 = $this->getJson('/api/products');
        $page1->assertOk()
            ->assertJsonCount(12, 'data')
            ->assertJsonPath('meta.per_page', 12)
            ->assertJsonPath('meta.total', 15)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'slug', 'price', 'sale_price', 'stock', 'category', 'brand'],
                ],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonMissing(['slug' => 'san-pham-an']);

        $this->getJson('/api/products?page=2')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta.current_page', 2);

        $this->getJson('/api/products?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.per_page', 5)
            ->assertJsonPath('meta.last_page', 3);
    }

    public function test_products_show_returns_product_detail_by_slug_or_id_and_404_when_missing(): void
    {
        $slug = 'sofa-goc-l-vai-ni-bac-au-oslo-2m6';

        $this->getJson('/api/products/'.$slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $slug)
            ->assertJsonCount(2, 'data.images')
            ->assertJsonStructure([
                'data' => [
                    'id', 'name', 'slug', 'sku', 'thumbnail', 'short_description',
                    'description', 'price', 'sale_price', 'stock', 'sold_count',
                    'is_featured', 'category', 'brand',
                    'images' => [
                        '*' => ['id', 'image_path', 'alt_text', 'is_primary', 'sort_order'],
                    ],
                ],
            ]);

        $product = Product::where('slug', 'ban-tra-tron-mat-da-ceramic-chan-sat')->firstOrFail();

        $this->getJson('/api/products/'.$product->id)
            ->assertOk()
            ->assertJsonPath('data.slug', 'ban-tra-tron-mat-da-ceramic-chan-sat');

        $this->getJson('/api/products/khong-co-that')->assertNotFound();
        $this->getJson('/api/products/san-pham-an')->assertNotFound();
    }
}
