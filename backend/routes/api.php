<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->group(function () {
    Route::get('/all', [CategoryController::class, 'all']);
    Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
});
Route::apiResource('categories', CategoryController::class);

Route::prefix('brands')->group(function () {
    Route::get('/all', [BrandController::class, 'all']);
    Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
});
Route::apiResource('brands', BrandController::class);

Route::prefix('products')->group(function () {
    Route::get('/all', [ProductController::class, 'all']);
    Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
});
Route::apiResource('products', ProductController::class);
