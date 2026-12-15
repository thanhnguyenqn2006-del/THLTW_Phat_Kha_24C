<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Important: /all, /trash, and /slug/{slug} must be declared BEFORE apiResource so /{id} does not capture them.
Route::prefix('categories')->group(function () {
    Route::get('/all', [CategoryController::class, 'all']);
    Route::get('/trash', [CategoryController::class, 'trash']);
    Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
    Route::match(['post', 'put', 'patch'], '/{id}/restore', [CategoryController::class, 'restore']);
    Route::delete('/{id}/force', [CategoryController::class, 'forceDelete']);
});
Route::apiResource('categories', CategoryController::class);

Route::prefix('brands')->group(function () {
    Route::get('/all', [BrandController::class, 'all']);
    Route::get('/trash', [BrandController::class, 'trash']);
    Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
    Route::match(['post', 'put', 'patch'], '/{id}/restore', [BrandController::class, 'restore']);
    Route::delete('/{id}/force', [BrandController::class, 'forceDelete']);
});
Route::apiResource('brands', BrandController::class);

Route::prefix('products')->group(function () {
    Route::get('/all', [ProductController::class, 'all']);
    Route::get('/trash', [ProductController::class, 'trash']);
    Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
    Route::match(['post', 'put', 'patch'], '/{id}/restore', [ProductController::class, 'restore']);
    Route::delete('/{id}/force', [ProductController::class, 'forceDelete']);
});
Route::apiResource('products', ProductController::class);
