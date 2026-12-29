<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Get all active products without pagination.
     */
    public function all(Request $request): AnonymousResourceCollection
    {
        return ProductResource::collection($this->activeQuery($request)->get())
            ->additional(['success' => true]);
    }

    /**
     * Display a paginated listing of active products.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));

        $products = $this->activeQuery($request)
            ->paginate($perPage)
            ->appends($request->query());

        return ProductResource::collection($products)
            ->additional(['success' => true]);
    }

    /**
     * Store a newly created product with optional variants.
     */
    public function store(ProductRequest $request): JsonResponse
    {
        $data = $request->validated();
        $variants = $data['variants'] ?? [];
        unset($data['variants']);

        $data['stock'] = $data['stock'] ?? 0;
        $data['sold_count'] = $data['sold_count'] ?? 0;
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['is_active'] = $data['is_active'] ?? true;

        $product = DB::transaction(function () use ($data, $variants) {
            $product = Product::create($data);

            foreach ($variants as $variant) {
                $product->variants()->create($variant);
            }

            return $product->load(['category', 'brand', 'variants']);
        });

        return (new ProductResource($product))
            ->additional(['success' => true, 'message' => 'Tạo sản phẩm thành công'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified active product by ID or slug.
     */
    public function show(Request $request, string $idOrSlug): ProductResource|JsonResponse
    {
        $query = $this->detailQuery($request->boolean('all_status'));
        $product = ctype_digit($idOrSlug)
            ? $query->where('id', (int) $idOrSlug)->first()
            : $query->where('slug', $idOrSlug)->first();

        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm.'], 404);
        }

        $related = ProductResource::collection(
            Product::query()
                ->active()
                ->with(['category', 'brand'])
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->orderByDesc('sold_count')
                ->limit(4)
                ->get()
        );

        return (new ProductResource($product))
            ->additional([
                'success' => true,
                'related_products' => $related,
            ]);
    }

    /**
     * Display the specified active product by slug.
     */
    public function showBySlug(Request $request, string $slug): ProductResource|JsonResponse
    {
        $product = $this->detailQuery($request->boolean('all_status'))->where('slug', $slug)->first();

        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm.'], 404);
        }

        return (new ProductResource($product))
            ->additional(['success' => true]);
    }

    /**
     * Update the specified product.
     */
    public function update(ProductRequest $request, string $id): ProductResource|JsonResponse
    {
        $product = ctype_digit($id) ? Product::find((int) $id) : null;
        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm.'], 404);
        }

        $data = $request->validated();
        unset($data['variants']);
        if (array_key_exists('stock', $data) && $data['stock'] === null) {
            $data['stock'] = 0;
        }
        if (array_key_exists('sold_count', $data) && $data['sold_count'] === null) {
            $data['sold_count'] = 0;
        }

        $product->update($data);

        return (new ProductResource($product->fresh()->load(['category', 'brand', 'variants'])))
            ->additional(['success' => true, 'message' => 'Cập nhật sản phẩm thành công']);
    }

    /**
     * Soft delete the specified product (when not referenced in orders).
     */
    public function destroy(string $id): JsonResponse
    {
        $product = ctype_digit($id) ? Product::find((int) $id) : null;
        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm.'], 404);
        }

        if ($this->hasOrderItems($product->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa sản phẩm đã có trong đơn hàng.',
            ], 422);
        }

        $product->delete();

        return response()->json(['success' => true, 'message' => 'Đã chuyển sản phẩm vào thùng rác (xóa mềm).']);
    }

    /**
     * List soft-deleted products (trash).
     */
    public function trash(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));
        $query = Product::onlyTrashed()
            ->with([
                'category' => fn ($q) => $q->withTrashed(),
                'brand' => fn ($q) => $q->withTrashed(),
            ])
            ->orderByDesc('deleted_at');

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', $request->query('q', ''))))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('sku', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%");
            });
        }

        return ProductResource::collection($query->paginate($perPage)->appends($request->query()))
            ->additional(['success' => true]);
    }

    /**
     * Restore a soft-deleted product from trash.
     */
    public function restore(string $id): ProductResource|JsonResponse
    {
        $product = ctype_digit($id) ? Product::onlyTrashed()->find((int) $id) : null;
        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm trong thùng rác.'], 404);
        }

        $product->restore();

        return (new ProductResource($product->fresh()->load(['category', 'brand', 'variants'])))
            ->additional(['success' => true, 'message' => 'Khôi phục sản phẩm thành công.']);
    }

    /**
     * Permanently delete a product from trash.
     */
    public function forceDelete(string $id): JsonResponse
    {
        $product = ctype_digit($id) ? Product::onlyTrashed()->find((int) $id) : null;
        if ($product === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm trong thùng rác.'], 404);
        }

        if ($this->hasOrderItems($product->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa vĩnh viễn sản phẩm đã có trong đơn hàng.',
            ], 422);
        }

        $product->forceDelete();

        return response()->json(['success' => true, 'message' => 'Đã xóa vĩnh viễn sản phẩm.']);
    }

    private function hasOrderItems(int $productId): bool
    {
        return Schema::hasTable('order_items')
            && DB::table('order_items')->where('product_id', $productId)->exists();
    }

    private function detailQuery(bool $allStatus = false): Builder
    {
        return Product::query()
            ->when(!$allStatus, fn (Builder $q) => $q->active())
            ->with([
                'category',
                'brand',
                'variants' => fn ($q) => $q->active(),
            ]);
    }

    private function activeQuery(Request $request): Builder
    {
        $query = Product::query()
            ->when(!$request->boolean('all_status'), fn (Builder $q) => $q->active())
            ->with([
                'category',
                'brand',
                'variants' => fn ($q) => $q->active(),
            ]);

        if ($request->has('is_active') && $request->query('is_active') !== '') {
            $isActive = filter_var($request->query('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

        $this->applyCategoryFilter($query, $request);
        $this->applyBrandFilter($query, $request);

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', $request->query('q', ''))))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('min_price') && is_numeric($request->query('min_price'))) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [(float) $request->query('min_price')]);
        }

        if ($request->filled('max_price') && is_numeric($request->query('max_price'))) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [(float) $request->query('max_price')]);
        }

        if ($request->has('featured') || $request->has('is_featured')) {
            $featured = filter_var(
                $request->query('featured', $request->query('is_featured')),
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
            if ($featured !== null) {
                $query->where('is_featured', $featured);
            }
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        $sort = (string) $request->query('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'bestseller' => $query->orderByDesc('sold_count')->orderByDesc('id'),
            'oldest' => $query->orderBy('id'),
            default => $query->orderByDesc('id'),
        };

        return $query;
    }

    private function applyCategoryFilter(Builder $query, Request $request): void
    {
        $categoryParam = $request->query('category_id', $request->query('category'));
        if ($categoryParam === null || $categoryParam === '') {
            return;
        }

        $categoryQuery = Category::query()->active()->with('children:id,parent_id');
        $category = ctype_digit((string) $categoryParam)
            ? $categoryQuery->where('id', (int) $categoryParam)->first()
            : $categoryQuery->where('slug', (string) $categoryParam)->first();

        if ($category === null) {
            $query->whereRaw('1 = 0');
            return;
        }

        $categoryIds = $category->children->pluck('id')->push($category->id)->all();
        $query->whereIn('category_id', $categoryIds);
    }

    private function applyBrandFilter(Builder $query, Request $request): void
    {
        $brandParam = $request->query('brand_id', $request->query('brand'));
        if ($brandParam === null || $brandParam === '') {
            return;
        }

        $brandQuery = Brand::query()->active();
        $brand = ctype_digit((string) $brandParam)
            ? $brandQuery->where('id', (int) $brandParam)->first()
            : $brandQuery->where('slug', (string) $brandParam)->first();

        if ($brand === null) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where('brand_id', $brand->id);
    }
}
