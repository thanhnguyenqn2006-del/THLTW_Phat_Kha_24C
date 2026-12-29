<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Get all active categories without pagination.
     */
    public function all(Request $request): AnonymousResourceCollection
    {
        $query = $this->activeQuery($request);

        if ($request->boolean('only_parents')) {
            $query->whereNull('parent_id');
        }

        return CategoryResource::collection($query->get())
            ->additional(['success' => true]);
    }

    /**
     * Display a paginated listing of active categories.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));
        $categories = $this->activeQuery($request)
            ->paginate($perPage)
            ->appends($request->query());

        return CategoryResource::collection($categories)
            ->additional(['success' => true]);
    }

    /**
     * Store a newly created category.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['is_active'] = $data['is_active'] ?? true;

        $category = Category::create($data);

        return (new CategoryResource($category))
            ->additional(['success' => true, 'message' => 'Tạo danh mục thành công'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified category by ID or slug.
     */
    public function show(Request $request, string $idOrSlug): CategoryResource|JsonResponse
    {
        $query = $this->detailQuery($request->boolean('all_status'));
        $category = ctype_digit($idOrSlug)
            ? $query->where('id', (int) $idOrSlug)->first()
            : $query->where('slug', $idOrSlug)->first();

        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục.'], 404);
        }

        return (new CategoryResource($category))
            ->additional(['success' => true]);
    }

    /**
     * Display the specified active category by slug.
     */
    public function showBySlug(Request $request, string $slug): CategoryResource|JsonResponse
    {
        $category = $this->detailQuery($request->boolean('all_status'))->where('slug', $slug)->first();

        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục.'], 404);
        }

        return (new CategoryResource($category))
            ->additional(['success' => true]);
    }

    /**
     * Update the specified category.
     */
    public function update(CategoryRequest $request, string $id): CategoryResource|JsonResponse
    {
        $category = ctype_digit($id) ? Category::find((int) $id) : null;
        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục.'], 404);
        }

        $data = $request->validated();
        if (array_key_exists('sort_order', $data) && $data['sort_order'] === null) {
            $data['sort_order'] = 0;
        }

        $category->update($data);

        return (new CategoryResource($category->fresh()))
            ->additional(['success' => true, 'message' => 'Cập nhật danh mục thành công']);
    }

    /**
     * Soft delete the specified category (only when it has no child categories or products).
     */
    public function destroy(string $id): JsonResponse
    {
        $category = ctype_digit($id) ? Category::withCount(['children', 'products'])->find((int) $id) : null;
        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục.'], 404);
        }

        if ($category->children_count > 0 || $category->products_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa danh mục đang có danh mục con hoặc sản phẩm.',
            ], 422);
        }

        $category->delete();

        return response()->json(['success' => true, 'message' => 'Đã chuyển danh mục vào thùng rác (xóa mềm).']);
    }

    /**
     * List soft-deleted categories (trash).
     */
    public function trash(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));
        $query = Category::onlyTrashed()
            ->with('parent:id,name,slug')
            ->withCount(['products' => fn (Builder $q) => $q->withTrashed()])
            ->orderByDesc('deleted_at');

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', '')))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        return CategoryResource::collection($query->paginate($perPage)->appends($request->query()))
            ->additional(['success' => true]);
    }

    /**
     * Restore a soft-deleted category from trash.
     */
    public function restore(string $id): CategoryResource|JsonResponse
    {
        $category = ctype_digit($id) ? Category::onlyTrashed()->find((int) $id) : null;
        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục trong thùng rác.'], 404);
        }

        $category->restore();

        return (new CategoryResource($category->fresh()))
            ->additional(['success' => true, 'message' => 'Khôi phục danh mục thành công.']);
    }

    /**
     * Permanently delete a category from trash.
     */
    public function forceDelete(string $id): JsonResponse
    {
        $category = ctype_digit($id)
            ? Category::onlyTrashed()
                ->withCount([
                    'children' => fn (Builder $q) => $q->withTrashed(),
                    'products' => fn (Builder $q) => $q->withTrashed(),
                ])
                ->find((int) $id)
            : null;

        if ($category === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy danh mục trong thùng rác.'], 404);
        }

        if ($category->children_count > 0 || $category->products_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa vĩnh viễn danh mục đang có danh mục con hoặc sản phẩm (kể cả trong thùng rác).',
            ], 422);
        }

        $category->forceDelete();

        return response()->json(['success' => true, 'message' => 'Đã xóa vĩnh viễn danh mục.']);
    }

    private function activeQuery(Request $request): Builder
    {
        $query = Category::query()
            ->when(!$request->boolean('all_status'), fn (Builder $q) => $q->active())
            ->with([
                'parent:id,name,slug',
                'children' => fn ($q) => $q->active(),
            ])
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($request->has('is_active') && $request->query('is_active') !== '') {
            $isActive = filter_var($request->query('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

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

    private function detailQuery(bool $allStatus = false): Builder
    {
        return Category::query()
            ->when(!$allStatus, fn (Builder $q) => $q->active())
            ->with([
                'parent:id,name,slug',
                'children' => fn ($q) => $q->active()->withCount(['products' => fn ($pq) => $pq->active()]),
            ])
            ->withCount(['products' => fn ($q) => $q->active()]);
    }
}
