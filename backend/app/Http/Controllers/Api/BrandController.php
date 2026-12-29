<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Get all active brands without pagination.
     */
    public function all(Request $request): AnonymousResourceCollection
    {
        return BrandResource::collection($this->activeQuery($request)->get())
            ->additional(['success' => true]);
    }

    /**
     * Display a paginated listing of active brands.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));
        $brands = $this->activeQuery($request)
            ->paginate($perPage)
            ->appends($request->query());

        return BrandResource::collection($brands)
            ->additional(['success' => true]);
    }

    /**
     * Store a newly created brand.
     */
    public function store(BrandRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? true;

        $brand = Brand::create($data);

        return (new BrandResource($brand))
            ->additional(['success' => true, 'message' => 'Tạo thương hiệu thành công'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified brand by ID or slug.
     */
    public function show(Request $request, string $idOrSlug): BrandResource|JsonResponse
    {
        $query = $this->detailQuery($request->boolean('all_status'));
        $brand = ctype_digit($idOrSlug)
            ? $query->where('id', (int) $idOrSlug)->first()
            : $query->where('slug', $idOrSlug)->first();

        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu.'], 404);
        }

        return (new BrandResource($brand))
            ->additional(['success' => true]);
    }

    /**
     * Display the specified active brand by slug.
     */
    public function showBySlug(Request $request, string $slug): BrandResource|JsonResponse
    {
        $brand = $this->detailQuery($request->boolean('all_status'))->where('slug', $slug)->first();

        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu.'], 404);
        }

        return (new BrandResource($brand))
            ->additional(['success' => true]);
    }

    /**
     * Update the specified brand.
     */
    public function update(BrandRequest $request, string $id): BrandResource|JsonResponse
    {
        $brand = ctype_digit($id) ? Brand::find((int) $id) : null;
        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu.'], 404);
        }

        $brand->update($request->validated());

        return (new BrandResource($brand->fresh()))
            ->additional(['success' => true, 'message' => 'Cập nhật thương hiệu thành công']);
    }

    /**
     * Soft delete the specified brand (only when it has no linked products).
     */
    public function destroy(string $id): JsonResponse
    {
        $brand = ctype_digit($id) ? Brand::withCount('products')->find((int) $id) : null;
        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu.'], 404);
        }

        if ($brand->products_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa thương hiệu đang có sản phẩm liên kết.',
            ], 422);
        }

        $brand->delete();

        return response()->json(['success' => true, 'message' => 'Đã chuyển thương hiệu vào thùng rác (xóa mềm).']);
    }

    /**
     * List soft-deleted brands (trash).
     */
    public function trash(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, (int) $request->query('per_page', $request->query('limit', 12))));
        $query = Brand::onlyTrashed()
            ->withCount(['products' => fn (Builder $q) => $q->withTrashed()])
            ->orderByDesc('deleted_at');

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', '')))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        return BrandResource::collection($query->paginate($perPage)->appends($request->query()))
            ->additional(['success' => true]);
    }

    /**
     * Restore a soft-deleted brand from trash.
     */
    public function restore(string $id): BrandResource|JsonResponse
    {
        $brand = ctype_digit($id) ? Brand::onlyTrashed()->find((int) $id) : null;
        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu trong thùng rác.'], 404);
        }

        $brand->restore();

        return (new BrandResource($brand->fresh()))
            ->additional(['success' => true, 'message' => 'Khôi phục thương hiệu thành công.']);
    }

    /**
     * Permanently delete a brand from trash.
     */
    public function forceDelete(string $id): JsonResponse
    {
        $brand = ctype_digit($id)
            ? Brand::onlyTrashed()
                ->withCount(['products' => fn (Builder $q) => $q->withTrashed()])
                ->find((int) $id)
            : null;

        if ($brand === null) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thương hiệu trong thùng rác.'], 404);
        }

        if ($brand->products_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa vĩnh viễn thương hiệu đang có sản phẩm liên kết (kể cả trong thùng rác).',
            ], 422);
        }

        $brand->forceDelete();

        return response()->json(['success' => true, 'message' => 'Đã xóa vĩnh viễn thương hiệu.']);
    }

    private function activeQuery(Request $request): Builder
    {
        $query = Brand::query()
            ->when(!$request->boolean('all_status'), fn (Builder $q) => $q->active())
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name');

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

        return $query;
    }

    private function detailQuery(bool $allStatus = false): Builder
    {
        return Brand::query()
            ->when(!$allStatus, fn (Builder $q) => $q->active())
            ->withCount(['products' => fn ($q) => $q->active()]);
    }
}
