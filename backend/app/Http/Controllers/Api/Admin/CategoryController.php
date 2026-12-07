<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Category::query()
            ->with('parent:id,name')
            ->withCount(['products', 'children'])
            ->orderBy('sort_order')
            ->orderByDesc('id');

        $this->applyKeyword($query, $request, ['name', 'slug', 'description']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('parent_id')) {
            $query->where('parent_id', (int) $request->query('parent_id'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Category::class, $data['slug'] ?: $data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $data['is_featured'] ?? false;
        $data['is_active'] = $data['is_active'] ?? true;

        $category = Category::create($data);

        return $this->successResponse($category, 'Thêm danh mục thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::with(['parent:id,name', 'children:id,parent_id,name'])->withCount('products')->find($id);
        if (!$category) {
            return $this->errorResponse('Không tìm thấy danh mục.', 404);
        }

        return $this->successResponse($category);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::find($id);
        if (!$category) {
            return $this->errorResponse('Không tìm thấy danh mục.', 404);
        }

        $data = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (($data['parent_id'] ?? null) === $id) {
            return $this->errorResponse('Danh mục không thể tự làm danh mục cha của chính nó.', 422);
        }

        $data['slug'] = $this->uniqueSlug(Category::class, $data['slug'] ?: $data['name'], $id);
        $category->update($data);

        return $this->successResponse($category->fresh(), 'Cập nhật danh mục thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $category = Category::withCount(['products', 'children'])->find($id);
        if (!$category) {
            return $this->errorResponse('Không tìm thấy danh mục.', 404);
        }

        if ($category->products_count > 0) {
            return $this->errorResponse("Không thể xóa danh mục đang có {$category->products_count} sản phẩm.", 422);
        }

        if ($category->children_count > 0) {
            return $this->errorResponse("Không thể xóa danh mục đang có {$category->children_count} danh mục con.", 422);
        }

        $category->delete();

        return $this->successResponse(null, 'Xóa danh mục thành công');
    }
}
