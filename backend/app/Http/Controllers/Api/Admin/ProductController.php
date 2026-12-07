<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockVoucherItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::query()
            ->with(['category:id,name', 'brand:id,name'])
            ->orderByDesc('id');

        $this->applyKeyword($query, $request, ['name', 'slug', 'sku', 'short_description']);

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->query('category_id'));
        }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', (int) $request->query('brand_id'));
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->uniqueSlug(Product::class, $data['slug'] ?: $data['name']);

        $product = DB::transaction(function () use ($data) {
            $images = $data['images'] ?? [];
            unset($data['images']);

            $product = Product::create($data);
            $this->syncImages($product, $images);

            return $product->load(['category:id,name', 'brand:id,name', 'images']);
        });

        return $this->successResponse($product, 'Thêm sản phẩm thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['category:id,name', 'brand:id,name', 'images'])->find($id);
        if (!$product) {
            return $this->errorResponse('Không tìm thấy sản phẩm.', 404);
        }

        return $this->successResponse($product);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->errorResponse('Không tìm thấy sản phẩm.', 404);
        }

        $data = $this->validateProduct($request, $id);
        $data['slug'] = $this->uniqueSlug(Product::class, $data['slug'] ?: $data['name'], $id);

        $updated = DB::transaction(function () use ($product, $data) {
            $images = $data['images'] ?? null;
            unset($data['images']);

            $product->update($data);
            if ($images !== null) {
                $this->syncImages($product, $images);
            }

            return $product->fresh(['category:id,name', 'brand:id,name', 'images']);
        });

        return $this->successResponse($updated, 'Cập nhật sản phẩm thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->errorResponse('Không tìm thấy sản phẩm.', 404);
        }

        if (OrderItem::where('product_id', $id)->exists()) {
            return $this->errorResponse('Không thể xóa sản phẩm đã tồn tại trong đơn hàng (hãy ẩn sản phẩm thay vì xóa).', 422);
        }

        if (StockVoucherItem::where('product_id', $id)->exists()) {
            return $this->errorResponse('Không thể xóa sản phẩm đã phát sinh phiếu nhập/xuất kho.', 422);
        }

        $product->delete();

        return $this->successResponse(null, 'Xóa sản phẩm thành công');
    }

    private function validateProduct(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($id)],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
        ]);
    }

    private function syncImages(Product $product, array $images): void
    {
        $product->images()->delete();
        foreach (array_values($images) as $index => $path) {
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'is_primary' => $index === 0,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
