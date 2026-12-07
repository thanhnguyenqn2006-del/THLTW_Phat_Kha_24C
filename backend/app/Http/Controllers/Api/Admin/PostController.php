<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Post::query()->with(['topic:id,name', 'author:id,name'])->orderByDesc('id');
        $this->applyKeyword($query, $request, ['title', 'slug', 'excerpt']);

        if ($request->filled('topic_id')) {
            $query->where('topic_id', (int) $request->query('topic_id'));
        }
        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'topic_id' => ['nullable', 'integer', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $data['author_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug(Post::class, $data['slug'] ?: $data['title']);
        $data['is_published'] = $data['is_published'] ?? true;
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? now() : null);

        return $this->successResponse(Post::create($data), 'Thêm bài viết thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $post = Post::with(['topic:id,name', 'author:id,name'])->find($id);
        if (!$post) {
            return $this->errorResponse('Không tìm thấy bài viết.', 404);
        }

        return $this->successResponse($post);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $post = Post::find($id);
        if (!$post) {
            return $this->errorResponse('Không tìm thấy bài viết.', 404);
        }

        $data = $request->validate([
            'topic_id' => ['nullable', 'integer', 'exists:topics,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $data['slug'] = $this->uniqueSlug(Post::class, $data['slug'] ?: $data['title'], $id);
        $post->update($data);

        return $this->successResponse($post->fresh(), 'Cập nhật bài viết thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $post = Post::find($id);
        if (!$post) {
            return $this->errorResponse('Không tìm thấy bài viết.', 404);
        }

        $post->delete();

        return $this->successResponse(null, 'Xóa bài viết thành công');
    }
}
