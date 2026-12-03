<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * GET /api/products
     * Return paginated active products (default 12 per page, configurable via ?per_page=).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->query('per_page', 12);
        $perPage = max(1, min($perPage, 100));

        $products = Product::active()
            ->with(['category', 'brand'])
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }
}

