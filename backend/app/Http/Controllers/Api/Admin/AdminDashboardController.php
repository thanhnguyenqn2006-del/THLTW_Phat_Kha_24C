<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    /**
     * GET /api/admin/dashboard - Thống kê tổng quan cho trang quản trị.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'categories_count' => Category::count(),
                'categories_trashed_count' => Category::onlyTrashed()->count(),
                'brands_count' => Brand::count(),
                'brands_trashed_count' => Brand::onlyTrashed()->count(),
                'products_count' => Product::count(),
                'products_trashed_count' => Product::onlyTrashed()->count(),
                'members_count' => Member::count(),
                'admins_count' => Admin::count(),
            ],
        ]);
    }
}
