<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TopicController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Topic::query()->withCount('posts')->orderBy('sort_order')->orderByDesc('id');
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
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Topic::class, $data['slug'] ?: $data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->successResponse(Topic::create($data), 'Thêm chủ đề bài viết thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $topic = Topic::withCount('posts')->find($id);
        if (!$topic) {
            return $this->errorResponse('Không tìm thấy chủ đề bài viết.', 404);
        }

        return $this->successResponse($topic);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $topic = Topic::find($id);
        if (!$topic) {
            return $this->errorResponse('Không tìm thấy chủ đề bài viết.', 404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = $this->uniqueSlug(Topic::class, $data['slug'] ?: $data['name'], $id);
        $topic->update($data);

        return $this->successResponse($topic->fresh(), 'Cập nhật chủ đề bài viết thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $topic = Topic::withCount('posts')->find($id);
        if (!$topic) {
            return $this->errorResponse('Không tìm thấy chủ đề bài viết.', 404);
        }

        if ($topic->posts_count > 0) {
            return $this->errorResponse("Không thể xóa chủ đề đang có {$topic->posts_count} bài viết.", 422);
        }

        $topic->delete();

        return $this->successResponse(null, 'Xóa chủ đề bài viết thành công');
    }
}
