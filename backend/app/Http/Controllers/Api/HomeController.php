<?php

namespace App\Http\Controllers\Api;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class HomeController extends ApiController
{
    /**
     * Get homepage payload: banners, featured categories, newest/bestselling products, latest posts.
     */
    public function index(): JsonResponse
    {
        $banners = Banner::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $featuredCategories = Category::query()
            ->active()
            ->where('is_featured', true)
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $newestProducts = Product::query()
            ->active()
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $bestsellingProducts = Product::query()
            ->active()
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->orderByDesc('sold_count')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->with(['topic:id,name,slug', 'author:id,name'])
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return $this->successResponse([
            'banners' => $banners,
            'featured_categories' => $featuredCategories,
            'newest_products' => $newestProducts,
            'bestselling_products' => $bestsellingProducts,
            'latest_posts' => $latestPosts,
        ], 'Lấy dữ liệu trang chủ thành công');
    }

    /**
     * Get public site settings and active header/footer navigation menus.
     */
    public function siteConfig(): JsonResponse
    {
        $settings = Setting::query()->pluck('value', 'key');

        $menus = Menu::query()
            ->active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('position');

        return $this->successResponse([
            'settings' => $settings,
            'menus' => [
                'header' => $menus->get('header', collect())->values(),
                'footer' => $menus->get('footer', collect())->values(),
            ],
        ], 'Lấy cấu hình website thành công');
    }
}
