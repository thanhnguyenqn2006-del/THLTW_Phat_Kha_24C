<?php

namespace App\Http\Controllers\Api;

use App\Models\Contact;
use App\Models\Page;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentController extends ApiController
{
    /**
     * Get all active blog topics.
     */
    public function topics(): JsonResponse
    {
        $topics = Topic::query()
            ->active()
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->successResponse($topics, 'Lấy danh sách chủ đề thành công');
    }

    /**
     * Get paginated published posts, filterable by topic ID/slug and keyword (FUNC-POST-U-01).
     */
    public function posts(Request $request): JsonResponse
    {
        $perPage = $this->resolvePerPage($request, 9);
        $query = Post::query()
            ->published()
            ->with(['topic:id,name,slug', 'author:id,name'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($topicParam = $request->query('topic_id', $request->query('topic'))) {
            $topic = $this->findByIdOrSlug(Topic::query()->active(), (string) $topicParam);
            if ($topic === null) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('topic_id', $topic->id);
            }
        }

        if ($keyword = trim((string) $request->query('keyword', $request->query('search', '')))) {
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('excerpt', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%");
            });
        }

        return $this->paginatedResponse($query->paginate($perPage), 'Lấy danh sách bài viết thành công');
    }

    /**
     * Get single published post detail by ID or slug (FUNC-POST-U-02).
     */
    public function postDetail(string $idOrSlug): JsonResponse
    {
        $query = Post::query()
            ->published()
            ->with(['topic:id,name,slug', 'author:id,name']);

        $post = $this->findByIdOrSlug($query, $idOrSlug);

        if ($post === null) {
            return $this->errorResponse('Không tìm thấy bài viết.', 404);
        }

        $relatedPosts = Post::query()
            ->published()
            ->with(['topic:id,name,slug'])
            ->where('topic_id', $post->topic_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $payload = $post->toArray();
        $payload['related_posts'] = $relatedPosts;

        return $this->successResponse($payload, 'Lấy chi tiết bài viết thành công');
    }

    /**
     * Get single static page by slug (FUNC-PAGE-U-01).
     */
    public function pageDetail(string $slug): JsonResponse
    {
        $page = Page::query()->active()->where('slug', $slug)->first();

        if ($page === null) {
            return $this->errorResponse('Không tìm thấy trang nội dung.', 404);
        }

        return $this->successResponse($page, 'Lấy trang đơn thành công');
    }

    /**
     * Submit a customer contact / support request (FUNC-CONTACT-U-01).
     */
    public function storeContact(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $user = Auth::guard('sanctum')->user();

        $contact = Contact::create([
            'user_id' => $user?->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
        ]);

        return $this->successResponse($contact, 'Gửi liên hệ thành công. Chúng tôi sẽ phản hồi sớm nhất.', 201);
    }
}
