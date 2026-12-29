<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CatalogCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): Admin
    {
        $admin = Admin::create([
            'username' => 'admin',
            'password' => '123456',
            'full_name' => 'Quản trị viên',
            'email' => 'admin@thltw.local',
            'role' => 'admin',
            'status' => 1,
        ]);

        Sanctum::actingAs($admin);

        return $admin;
    }

    public function test_category_crud_soft_delete_trash_restore_and_force_delete(): void
    {
        $this->actingAsAdmin();

        $createRes = $this->postJson('/api/admin/categories', [
            'name' => 'Ban cong San vuon',
            'description' => 'Mo ta test',
            'sort_order' => null,
            'status' => 1,
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', 'ban-cong-san-vuon')
            ->assertJsonPath('data.sort_order', 0)
            ->assertJsonPath('data.is_active', true);

        $catId = $createRes->json('data.id');

        // Duplicate slug blocked (422)
        $this->postJson('/api/admin/categories', ['name' => 'Ban cong San vuon'])
            ->assertStatus(422);

        // Update + self-parent check
        $this->putJson("/api/admin/categories/{$catId}", [
            'name' => 'Ban cong Cap nhat',
            'slug' => 'ban-cong-san-vuon',
            'is_active' => false,
        ])->assertStatus(200)
            ->assertJsonPath('data.name', 'Ban cong Cap nhat')
            ->assertJsonPath('data.is_active', false);

        // Show inactive with all_status=1
        $this->getJson("/api/admin/categories/{$catId}?all_status=1")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $catId);

        // Self parent returns 422
        $this->putJson("/api/admin/categories/{$catId}", [
            'parent_id' => $catId,
        ])->assertStatus(422);

        // Soft delete
        $this->deleteJson("/api/admin/categories/{$catId}")
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('categories', ['id' => $catId]);

        // Both /trash and /trashed work and are NOT captured by /{category}
        $this->getJson('/api/admin/categories/trash')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $catId);

        $this->getJson('/api/admin/categories/trashed')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $catId);

        // Cannot assign trashed category as parent
        $this->postJson('/api/admin/categories', [
            'name' => 'Danh muc con loi',
            'parent_id' => $catId,
        ])->assertStatus(422);

        // Restore
        $this->patchJson("/api/admin/categories/{$catId}/restore")
            ->assertStatus(200)
            ->assertJsonPath('data.deleted_at', null);

        $this->assertNotSoftDeleted('categories', ['id' => $catId]);

        // Soft delete again and force delete
        $this->deleteJson("/api/admin/categories/{$catId}")->assertStatus(200);
        $this->deleteJson("/api/admin/categories/{$catId}/force")->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $catId]);

        // Non-numeric ID returns 404 JSON instead of 500
        $this->deleteJson('/api/admin/categories/not-a-number')->assertStatus(404);
    }

    public function test_category_delete_conditions_with_children_and_products(): void
    {
        $this->actingAsAdmin();

        $parent = Category::create(['name' => 'Phong khach', 'slug' => 'phong-khach', 'is_active' => true]);
        $child = Category::create(['parent_id' => $parent->id, 'name' => 'Sofa', 'slug' => 'sofa', 'is_active' => true]);
        $brand = Brand::create(['name' => 'MOHO', 'slug' => 'moho', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $child->id,
            'brand_id' => $brand->id,
            'name' => 'Sofa Oslo',
            'slug' => 'sofa-oslo',
            'price' => 5000000,
        ]);

        // Cannot delete parent that has child
        $this->deleteJson("/api/admin/categories/{$parent->id}")->assertStatus(422);

        // Cannot delete child that has product
        $this->deleteJson("/api/admin/categories/{$child->id}")->assertStatus(422);

        // Soft delete product first -> now child can be soft-deleted, but NOT force-deleted while product is in trash
        $this->deleteJson("/api/admin/products/{$product->id}")->assertStatus(200);
        $this->deleteJson("/api/admin/categories/{$child->id}")->assertStatus(200);
        $this->deleteJson("/api/admin/categories/{$child->id}/force")->assertStatus(422);

        // After force-deleting product, child can be force-deleted
        $this->deleteJson("/api/admin/products/{$product->id}/force")->assertStatus(200);
        $this->deleteJson("/api/admin/categories/{$child->id}/force")->assertStatus(200);

        // Now parent has no children and can be soft-deleted + force-deleted
        $this->deleteJson("/api/admin/categories/{$parent->id}")->assertStatus(200);
        $this->deleteJson("/api/admin/categories/{$parent->id}/force")->assertStatus(200);
    }

    public function test_brand_crud_delete_condition_trash_restore_and_force_delete(): void
    {
        $this->actingAsAdmin();

        $category = Category::create(['name' => 'Phong ngu', 'slug' => 'phong-ngu', 'is_active' => true]);

        $createRes = $this->postJson('/api/admin/brands', [
            'name' => 'IKEA Test',
            'description' => 'Brand test',
        ])->assertStatus(201);

        $brandId = $createRes->json('data.id');

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brandId,
            'name' => 'Giuong ngu IKEA',
            'slug' => 'giuong-ngu-ikea',
            'price' => 4500000,
        ]);

        // Blocked when brand has product
        $this->deleteJson("/api/admin/brands/{$brandId}")->assertStatus(422);

        // Soft delete product -> soft delete brand -> force delete brand blocked while trashed product links to it
        $this->deleteJson("/api/admin/products/{$product->id}")->assertStatus(200);
        $this->deleteJson("/api/admin/brands/{$brandId}")->assertStatus(200);
        $this->assertSoftDeleted('brands', ['id' => $brandId]);

        $this->getJson('/api/admin/brands/trashed')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $brandId);

        $this->deleteJson("/api/admin/brands/{$brandId}/force")->assertStatus(422);

        // Restore brand
        $this->patchJson("/api/admin/brands/{$brandId}/restore")
            ->assertStatus(200)
            ->assertJsonPath('data.deleted_at', null);

        // Force delete product then delete & force-delete brand
        $this->deleteJson("/api/admin/products/{$product->id}/force")->assertStatus(200);
        $this->deleteJson("/api/admin/brands/{$brandId}")->assertStatus(200);
        $this->deleteJson("/api/admin/brands/{$brandId}/force")->assertStatus(200);
        $this->assertDatabaseMissing('brands', ['id' => $brandId]);
    }

    public function test_product_crud_order_items_constraint_trash_restore_and_force_delete(): void
    {
        $this->actingAsAdmin();

        $category = Category::create(['name' => 'Ban an', 'slug' => 'ban-an', 'is_active' => true]);
        $brand = Brand::create(['name' => 'Baya', 'slug' => 'baya', 'is_active' => true]);

        $createRes = $this->postJson('/api/admin/products', [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Ghe an test',
            'sku' => 'TEST-GA-01',
            'price' => 1500000,
            'sale_price' => 1200000,
            'stock' => null,
        ])->assertStatus(201)
            ->assertJsonPath('data.stock', 0);

        $productId = $createRes->json('data.id');

        $this->putJson("/api/admin/products/{$productId}", [
            'name' => 'Ghe an updated',
            'slug' => 'ghe-an-test',
            'stock' => 20,
        ])->assertStatus(200)
            ->assertJsonPath('data.stock', 20);

        // Simulate order_items table and verify product in order cannot be deleted
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
        });
        DB::table('order_items')->insert(['product_id' => $productId]);

        $this->deleteJson("/api/admin/products/{$productId}")->assertStatus(422);

        // Remove order reference -> soft delete, trash, restore, force delete succeed
        DB::table('order_items')->where('product_id', $productId)->delete();

        $this->deleteJson("/api/admin/products/{$productId}")->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $productId]);

        $this->getJson('/api/admin/products/trashed')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $productId);

        $this->patchJson("/api/admin/products/{$productId}/restore")
            ->assertStatus(200)
            ->assertJsonPath('data.deleted_at', null);

        $this->deleteJson("/api/admin/products/{$productId}")->assertStatus(200);
        $this->deleteJson("/api/admin/products/{$productId}/force")->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $productId]);

        Schema::dropIfExists('order_items');
    }
}
