<?php

use App\Http\Controllers\Api\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Api\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Api\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Api\Admin\DashboardAndSettingController;
use App\Http\Controllers\Api\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Api\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\PageController as AdminPageController;
use App\Http\Controllers\Api\Admin\PostController as AdminPostController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\StockController as AdminStockController;
use App\Http\Controllers\Api\Admin\TopicController as AdminTopicController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront APIs (Guest & Member)
|--------------------------------------------------------------------------
*/

Route::get('/home', [HomeController::class, 'index']);
Route::get('/site-config', [HomeController::class, 'siteConfig']);

// 9 Catalog Endpoints (all, paginated with per_page/limit, single by id/slug)
Route::prefix('categories')->group(function () {
    Route::get('/all', [CategoryController::class, 'all']);
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{idOrSlug}', [CategoryController::class, 'show']);
});

Route::prefix('brands')->group(function () {
    Route::get('/all', [BrandController::class, 'all']);
    Route::get('/', [BrandController::class, 'index']);
    Route::get('/{idOrSlug}', [BrandController::class, 'show']);
});

Route::prefix('products')->group(function () {
    Route::get('/all', [ProductController::class, 'all']);
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/{idOrSlug}', [ProductController::class, 'show']);
});

// Cart (Guest via X-Cart-Session / session_id, Member via Sanctum token)
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'show']);
    Route::post('/items', [CartController::class, 'addItem']);
    Route::put('/items/{productId}', [CartController::class, 'updateItem']);
    Route::delete('/items/{productId}', [CartController::class, 'removeItem']);
    Route::delete('/', [CartController::class, 'clear']);
});

// Coupon & Guest/Member Checkout
Route::post('/coupons/apply', [OrderController::class, 'applyCoupon']);
Route::post('/orders', [OrderController::class, 'store']);

// Content & Contact
Route::get('/topics', [ContentController::class, 'topics']);
Route::get('/posts', [ContentController::class, 'posts']);
Route::get('/posts/{idOrSlug}', [ContentController::class, 'postDetail']);
Route::get('/pages/{slug}', [ContentController::class, 'pageDetail']);
Route::post('/contacts', [ContentController::class, 'storeContact']);

// Member Authentication
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Member APIs
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active.user'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/profile/password', [AuthController::class, 'changePassword']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{orderCodeOrId}', [OrderController::class, 'show']);
    Route::post('/orders/{orderCodeOrId}/cancel', [OrderController::class, 'cancel']);
});

/*
|--------------------------------------------------------------------------
| Admin Back-Office APIs
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'adminLogin']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'profile']);

        Route::get('/dashboard', [DashboardAndSettingController::class, 'dashboard']);
        Route::get('/settings', [DashboardAndSettingController::class, 'getSettings']);
        Route::put('/settings', [DashboardAndSettingController::class, 'updateSettings']);

        Route::apiResource('/categories', AdminCategoryController::class);
        Route::apiResource('/brands', AdminBrandController::class);
        Route::apiResource('/products', AdminProductController::class);
        Route::apiResource('/topics', AdminTopicController::class);
        Route::apiResource('/posts', AdminPostController::class);
        Route::apiResource('/pages', AdminPageController::class);
        Route::apiResource('/menus', AdminMenuController::class);
        Route::apiResource('/banners', AdminBannerController::class);
        Route::apiResource('/coupons', AdminCouponController::class);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/{id}', [AdminOrderController::class, 'show']);
        Route::put('/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);
        Route::post('/orders/{id}/cancel', [AdminOrderController::class, 'cancel']);

        Route::get('/members', [AdminMemberController::class, 'index']);
        Route::get('/members/{id}', [AdminMemberController::class, 'show']);
        Route::patch('/members/{id}/status', [AdminMemberController::class, 'toggleStatus']);
        Route::delete('/members/{id}', [AdminMemberController::class, 'destroy']);

        Route::get('/contacts', [AdminContactController::class, 'index']);
        Route::get('/contacts/{id}', [AdminContactController::class, 'show']);
        Route::put('/contacts/{id}', [AdminContactController::class, 'update']);
        Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy']);

        Route::get('/stocks', [AdminStockController::class, 'index']);
        Route::get('/stocks/{id}', [AdminStockController::class, 'show']);
        Route::post('/stocks/import', [AdminStockController::class, 'import']);
        Route::post('/stocks/export', [AdminStockController::class, 'export']);
    });
});
