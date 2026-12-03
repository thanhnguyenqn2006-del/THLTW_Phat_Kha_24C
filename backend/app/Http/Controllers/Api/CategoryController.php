<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * Return active root categories with active child categories sorted by sort_order.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return CategoryResource::collection($categories);
    }

    /**
     * GET /api/categories/{slug}
     * Return a single active category by slug (or numeric id), 404 if not found.
     */
    public function show(string $slug): CategoryResource
    {
        $category = Category::active()
            ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->where(function ($query) use ($slug) {
                if (is_numeric($slug)) {
                    $query->where('id', (int) $slug)->orWhere('slug', $slug);
                } else {
                    $query->where('slug', $slug);
                }
            })
            ->firstOrFail();

        return new CategoryResource($category);
    }
}

