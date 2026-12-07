<?php

namespace App\Http\Controllers\Api;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    /**
     * Get all active products without pagination.
     */
    public function all(Request $request): JsonResponse
    {
        $products = $this->buildQuery($request)->get();

        return $this->successResponse($products, 'Lấy tất cả sản phẩm thành công');
    }

    /**
     * Get paginated products with user-specified `per_page` or `limit`.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $this->resolvePerPage($request);
        $products = $this->buildQuery($request)->paginate($perPage);

        return $this->paginatedResponse($products, 'Lấy danh sách sản phẩm phân trang thành công');
    }

    /**
     * Get a single product by ID or slug, including gallery images and related products.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $query = Product::query()
            ->active()
            ->with(['category:id,name,slug,parent_id', 'brand:id,name,slug,logo', 'images']);

        $product = $this->findByIdOrSlug($query, $idOrSlug);

        if ($product === null) {
            return $this->errorResponse('Không tìm thấy sản phẩm', 404);
        }

        $relatedProducts = Product::query()
            ->active()
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderByDesc('sold_count')
            ->limit(4)
            ->get();

        $payload = $product->toArray();
        $payload['related_products'] = $relatedProducts;

        return $this->successResponse($payload, 'Lấy chi tiết sản phẩm thành công');
    }

    /**
     * Build shared product filter, keyword search, price range, and sort query.
     */
    private function buildQuery(Request $request): Builder
    {
        $query = Product::query()
            ->active()
            ->with(['category:id,name,slug,parent_id', 'brand:id,name,slug,logo', 'images']);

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
            $minPrice = (float) $request->query('min_price');
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [$minPrice]);
        }

        if ($request->filled('max_price') && is_numeric($request->query('max_price'))) {
            $maxPrice = (float) $request->query('max_price');
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [$maxPrice]);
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

        $this->applySort($query, (string) $request->query('sort', 'newest'));

        return $query;
    }

    /**
     * Filter products by category ID or slug, including child categories when a parent is selected.
     */
    private function applyCategoryFilter(Builder $query, Request $request): void
    {
        $categoryParam = $request->query('category_id', $request->query('category'));
        if ($categoryParam === null || $categoryParam === '') {
            return;
        }

        $category = $this->findByIdOrSlug(Category::query()->active()->with('children:id,parent_id'), (string) $categoryParam);
        if ($category === null) {
            $query->whereRaw('1 = 0');
            return;
        }

        $categoryIds = $category->children->pluck('id')->push($category->id)->all();
        $query->whereIn('category_id', $categoryIds);
    }

    /**
     * Filter products by brand ID or slug.
     */
    private function applyBrandFilter(Builder $query, Request $request): void
    {
        $brandParam = $request->query('brand_id', $request->query('brand'));
        if ($brandParam === null || $brandParam === '') {
            return;
        }

        $brand = $this->findByIdOrSlug(Brand::query()->active(), (string) $brandParam);
        if ($brand === null) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where('brand_id', $brand->id);
    }

    /**
     * Apply sorting option (`price_asc`, `price_desc`, `bestseller`, `oldest`, `newest`).
     */
    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'bestseller' => $query->orderByDesc('sold_count')->orderByDesc('id'),
            'oldest' => $query->orderBy('id'),
            default => $query->orderByDesc('id'),
        };
    }
}
