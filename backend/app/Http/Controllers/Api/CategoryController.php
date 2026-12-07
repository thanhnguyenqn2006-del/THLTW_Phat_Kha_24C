<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends ApiController
{
    /**
     * Get all active categories without pagination.
     */
    public function all(Request $request): JsonResponse
    {
        $query = $this->buildQuery($request);

        if ($request->boolean('only_parents')) {
            $query->whereNull('parent_id');
        }

        $categories = $query->get();

        return $this->successResponse($categories, 'Lấy tất cả danh mục thành công');
    }

    /**
     * Get paginated categories with configurable `per_page` or `limit`.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $this->resolvePerPage($request);
        $categories = $this->buildQuery($request)->paginate($perPage);

        return $this->paginatedResponse($categories, 'Lấy danh sách danh mục phân trang thành công');
    }

    /**
     * Get a single category by ID or slug.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $query = Category::query()
            ->active()
            ->with([
                'parent:id,name,slug',
                'children' => fn ($q) => $q->active()->withCount(['products' => fn ($pq) => $pq->active()]),
            ])
            ->withCount(['products' => fn ($q) => $q->active()]);

        $category = $this->findByIdOrSlug($query, $idOrSlug);

        if ($category === null) {
            return $this->errorResponse('Không tìm thấy danh mục', 404);
        }

        return $this->successResponse($category, 'Lấy chi tiết danh mục thành công');
    }

    /**
     * Build shared category filter and relation query.
     */
    private function buildQuery(Request $request): Builder
    {
        $query = Category::query()
            ->active()
            ->with([
                'parent:id,name,slug',
                'children' => fn ($q) => $q->active(),
            ])
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', '')))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('parent_id')) {
            $query->where('parent_id', (int) $request->query('parent_id'));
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

        return $query;
    }
}
