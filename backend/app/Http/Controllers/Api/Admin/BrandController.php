<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Brand::query()->withCount('products')->orderByDesc('id');
        $this->applyKeyword($query, $request, ['name', 'slug', 'description']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Brand::class, $data['slug'] ?: $data['name']);
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->successResponse(Brand::create($data), 'Thêm thương hiệu thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $brand = Brand::withCount('products')->find($id);
        if (!$brand) {
            return $this->errorResponse('Không tìm thấy thương hiệu.', 404);
        }

        return $this->successResponse($brand);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $brand = Brand::find($id);
        if (!$brand) {
            return $this->errorResponse('Không tìm thấy thương hiệu.', 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Brand::class, $data['slug'] ?: $data['name'], $id);
        $brand->update($data);

        return $this->successResponse($brand->fresh(), 'Cập nhật thương hiệu thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $brand = Brand::withCount('products')->find($id);
        if (!$brand) {
            return $this->errorResponse('Không tìm thấy thương hiệu.', 404);
        }

        if ($brand->products_count > 0) {
            return $this->errorResponse("Không thể xóa thương hiệu đang có {$brand->products_count} sản phẩm.", 422);
        }

        $brand->delete();

        return $this->successResponse(null, 'Xóa thương hiệu thành công');
    }
}
