<?php

namespace App\Http\Controllers\Api;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends ApiController
{
    /**
     * Get all active brands without pagination.
     */
    public function all(Request $request): JsonResponse
    {
        $brands = $this->buildQuery($request)->get();

        return $this->successResponse($brands, 'Lấy tất cả thương hiệu thành công');
    }

    /**
     * Get paginated brands with configurable `per_page` or `limit`.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $this->resolvePerPage($request);
        $brands = $this->buildQuery($request)->paginate($perPage);

        return $this->paginatedResponse($brands, 'Lấy danh sách thương hiệu phân trang thành công');
    }

    /**
     * Get a single brand by ID or slug.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $query = Brand::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()]);

        $brand = $this->findByIdOrSlug($query, $idOrSlug);

        if ($brand === null) {
            return $this->errorResponse('Không tìm thấy thương hiệu', 404);
        }

        return $this->successResponse($brand, 'Lấy chi tiết thương hiệu thành công');
    }

    /**
     * Build shared brand filter and sort query.
     */
    private function buildQuery(Request $request): Builder
    {
        $query = Brand::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name');

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', '')))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        return $query;
    }
}
