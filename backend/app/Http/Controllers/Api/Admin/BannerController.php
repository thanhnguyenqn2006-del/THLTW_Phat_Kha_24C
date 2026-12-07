<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BannerController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Banner::query()->orderBy('sort_order')->orderByDesc('id');
        $this->applyKeyword($query, $request, ['title', 'subtitle', 'position']);

        if ($request->filled('position')) {
            $query->where('position', $request->query('position'));
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['position'] = $data['position'] ?? 'home_slider';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->successResponse(Banner::create($data), 'Thêm banner thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return $this->errorResponse('Không tìm thấy banner.', 404);
        }

        return $this->successResponse($banner);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return $this->errorResponse('Không tìm thấy banner.', 404);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $banner->update($data);

        return $this->successResponse($banner->fresh(), 'Cập nhật banner thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return $this->errorResponse('Không tìm thấy banner.', 404);
        }

        $banner->delete();

        return $this->successResponse(null, 'Xóa banner thành công');
    }
}
