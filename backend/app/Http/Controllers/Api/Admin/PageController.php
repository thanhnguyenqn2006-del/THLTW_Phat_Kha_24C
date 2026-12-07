<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Page::query()->orderByDesc('id');
        $this->applyKeyword($query, $request, ['title', 'slug']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Page::class, $data['slug'] ?: $data['title']);
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->successResponse(Page::create($data), 'Thêm trang đơn thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $page = Page::find($id);
        if (!$page) {
            return $this->errorResponse('Không tìm thấy trang đơn.', 404);
        }

        return $this->successResponse($page);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $page = Page::find($id);
        if (!$page) {
            return $this->errorResponse('Không tìm thấy trang đơn.', 404);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Page::class, $data['slug'] ?: $data['title'], $id);
        $page->update($data);

        return $this->successResponse($page->fresh(), 'Cập nhật trang đơn thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $page = Page::find($id);
        if (!$page) {
            return $this->errorResponse('Không tìm thấy trang đơn.', 404);
        }

        $page->delete();

        return $this->successResponse(null, 'Xóa trang đơn thành công');
    }
}
