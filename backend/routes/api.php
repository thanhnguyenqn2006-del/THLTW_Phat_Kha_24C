<?php

use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MemberAuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// ================= CÔNG KHAI (không cần token) =================
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/all', [CategoryController::class, 'all']);
    Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
    Route::get('/{category}', [CategoryController::class, 'show']);
});

Route::prefix('brands')->group(function () {
    Route::get('/', [BrandController::class, 'index']);
    Route::get('/all', [BrandController::class, 'all']);
    Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
    Route::get('/{brand}', [BrandController::class, 'show']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/all', [ProductController::class, 'all']);
    Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
    Route::get('/{product}', [ProductController::class, 'show']);
});

// ================= THÀNH VIÊN =================
Route::prefix('auth')->group(function () {
    // Không cần token
    Route::post('/register', [MemberAuthController::class, 'register']);
    Route::post('/login', [MemberAuthController::class, 'login'])->middleware('throttle:5,1');

    // Cần token thành viên
    Route::middleware(['auth:sanctum', 'user.type:member'])->group(function () {
        Route::post('/logout', [MemberAuthController::class, 'logout']);
        Route::get('/me', [MemberAuthController::class, 'me']);
        Route::put('/me', [MemberAuthController::class, 'updateProfile']);
        Route::put('/profile', [MemberAuthController::class, 'updateProfile']);
        Route::post('/password/otp', [MemberAuthController::class, 'sendPasswordOtp']);
        Route::put('/password', [MemberAuthController::class, 'changePasswordWithOtp']);
    });
});

// ================= QUẢN TRỊ =================
Route::prefix('admin')->name('admin.')->group(function () {
    // (1) Đăng nhập: chưa có token nên nằm NGOÀI nhóm middleware
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

    // (2) Mọi route bên dưới bắt buộc có token của Admin
    Route::middleware(['auth:sanctum', 'user.type:admin'])->group(function () {
        // Tài khoản quản trị
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::put('/password', [AdminAuthController::class, 'changePassword']);
        Route::post('/register', [AdminAuthController::class, 'register']);
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Danh mục, Thương hiệu, Sản phẩm (CRUD + SoftDelete + Trash + Restore + ForceDelete)
        // Route cố định (/all, /trash, /trashed, /slug/{slug}) khai báo TRƯỚC apiResource
        Route::prefix('categories')->group(function () {
            Route::get('/all', [CategoryController::class, 'all']);
            Route::get('/trash', [CategoryController::class, 'trash']);
            Route::get('/trashed', [CategoryController::class, 'trash']);
            Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
            Route::match(['post', 'put', 'patch'], '/{id}/restore', [CategoryController::class, 'restore'])->whereNumber('id');
            Route::delete('/{id}/force', [CategoryController::class, 'forceDelete'])->whereNumber('id');
        });
        Route::apiResource('categories', CategoryController::class);

        Route::prefix('brands')->group(function () {
            Route::get('/all', [BrandController::class, 'all']);
            Route::get('/trash', [BrandController::class, 'trash']);
            Route::get('/trashed', [BrandController::class, 'trash']);
            Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
            Route::match(['post', 'put', 'patch'], '/{id}/restore', [BrandController::class, 'restore'])->whereNumber('id');
            Route::delete('/{id}/force', [BrandController::class, 'forceDelete'])->whereNumber('id');
        });
        Route::apiResource('brands', BrandController::class);

        Route::prefix('products')->group(function () {
            Route::get('/all', [ProductController::class, 'all']);
            Route::get('/trash', [ProductController::class, 'trash']);
            Route::get('/trashed', [ProductController::class, 'trash']);
            Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
            Route::match(['post', 'put', 'patch'], '/{id}/restore', [ProductController::class, 'restore'])->whereNumber('id');
            Route::delete('/{id}/force', [ProductController::class, 'forceDelete'])->whereNumber('id');
        });
        Route::apiResource('products', ProductController::class);
    });
});
