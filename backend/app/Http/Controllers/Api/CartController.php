<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends ApiController
{
    /**
     * Get current cart with items and totals (FUNC-CART-01..03).
     */
    public function show(Request $request): JsonResponse
    {
        $cart = $this->resolveCart($request, false);

        if ($cart === null) {
            return $this->successResponse([
                'session_id' => $this->extractSessionId($request),
                'items' => [],
                'total_quantity' => 0,
                'subtotal' => 0,
                'discount_amount' => 0,
                'total_amount' => 0,
                'applied_coupon' => null,
            ], 'Giỏ hàng hiện đang trống');
        }

        return $this->successResponse($this->formatCart($cart), 'Lấy giỏ hàng thành công');
    }

    /**
     * Add product to cart with stock check (FUNC-CART-01).
     */
    public function addItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()->active()->find($data['product_id']);
        if ($product === null) {
            return $this->errorResponse('Sản phẩm không tồn tại hoặc đang bị ẩn.', 404);
        }

        if ($product->stock <= 0) {
            return $this->errorResponse('Sản phẩm đã hết hàng.', 422);
        }

        $cart = $this->resolveCart($request, true);
        $existing = CartItem::where('cart_id', $cart->id)->where('product_id', $product->id)->first();
        $newQuantity = ($existing?->quantity ?? 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return $this->errorResponse("Số lượng vượt quá tồn kho hiện tại (còn {$product->stock} sản phẩm).", 422);
        }

        $unitPrice = $product->sale_price ?? $product->price;

        CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $product->id],
            ['quantity' => $newQuantity, 'unit_price' => $unitPrice]
        );

        return $this->successResponse($this->formatCart($cart), 'Đã thêm sản phẩm vào giỏ hàng');
    }

    /**
     * Update cart item quantity with stock check (FUNC-CART-02).
     */
    public function updateItem(Request $request, int $productId): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart = $this->resolveCart($request, false);
        if ($cart === null) {
            return $this->errorResponse('Không tìm thấy giỏ hàng.', 404);
        }

        $item = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->first();
        if ($item === null) {
            return $this->errorResponse('Sản phẩm không có trong giỏ hàng.', 404);
        }

        if ($data['quantity'] === 0) {
            $item->delete();
            return $this->successResponse($this->formatCart($cart), 'Đã xóa sản phẩm khỏi giỏ hàng');
        }

        $product = Product::query()->active()->find($productId);
        if ($product === null) {
            return $this->errorResponse('Sản phẩm không tồn tại hoặc đã ngừng bán.', 404);
        }

        if ($data['quantity'] > $product->stock) {
            return $this->errorResponse("Số lượng vượt quá tồn kho hiện tại (còn {$product->stock} sản phẩm).", 422);
        }

        $item->update([
            'quantity' => $data['quantity'],
            'unit_price' => $product->sale_price ?? $product->price,
        ]);

        return $this->successResponse($this->formatCart($cart), 'Đã cập nhật số lượng giỏ hàng');
    }

    /**
     * Remove a product from cart (FUNC-CART-03).
     */
    public function removeItem(Request $request, int $productId): JsonResponse
    {
        $cart = $this->resolveCart($request, false);
        if ($cart === null) {
            return $this->errorResponse('Không tìm thấy giỏ hàng.', 404);
        }

        $deleted = CartItem::where('cart_id', $cart->id)->where('product_id', $productId)->delete();
        if ($deleted === 0) {
            return $this->errorResponse('Sản phẩm không có trong giỏ hàng.', 404);
        }

        return $this->successResponse($this->formatCart($cart), 'Đã xóa sản phẩm khỏi giỏ hàng');
    }

    /**
     * Clear all items and applied coupon in current cart.
     */
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->resolveCart($request, false);
        if ($cart !== null) {
            $cart->items()->delete();
            $cart->update(['coupon_id' => null]);
        }

        return $this->successResponse(null, 'Đã xóa toàn bộ giỏ hàng');
    }

    /**
     * Resolve cart by authenticated Sanctum user or guest `session_id`.
     */
    public function resolveCart(Request $request, bool $createIfMissing): ?Cart
    {
        $user = Auth::guard('sanctum')->user();

        if ($user) {
            $cart = Cart::where('user_id', $user->id)->first();
            if ($cart || !$createIfMissing) {
                return $cart;
            }

            return Cart::create(['user_id' => $user->id]);
        }

        $sessionId = $this->extractSessionId($request);
        if (!$sessionId && !$createIfMissing) {
            return null;
        }

        if (!$sessionId) {
            $sessionId = (string) Str::uuid();
        }

        $cart = Cart::where('session_id', $sessionId)->first();
        if ($cart || !$createIfMissing) {
            return $cart;
        }

        return Cart::create(['session_id' => $sessionId]);
    }

    /**
     * Format cart response with recalculated subtotal, coupon discount, and total.
     */
    public function formatCart(Cart $cart): array
    {
        $cart->load(['items.product:id,name,slug,thumbnail,price,sale_price,stock,is_active', 'coupon']);

        $subtotal = 0.0;
        $totalQuantity = 0;

        $items = $cart->items->map(function (CartItem $item) use (&$subtotal, &$totalQuantity) {
            $effectivePrice = $item->product
                ? (float) ($item->product->sale_price ?? $item->product->price)
                : (float) $item->unit_price;
            $lineTotal = $effectivePrice * $item->quantity;
            $subtotal += $lineTotal;
            $totalQuantity += $item->quantity;

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $effectivePrice,
                'total_price' => $lineTotal,
                'product' => $item->product,
            ];
        })->values();

        $discountAmount = 0.0;
        $appliedCoupon = null;

        if ($cart->coupon) {
            $check = $cart->coupon->validateForSubtotal($subtotal);
            if ($check['valid']) {
                $discountAmount = $check['discount_amount'];
                $appliedCoupon = [
                    'id' => $cart->coupon->id,
                    'code' => $cart->coupon->code,
                    'name' => $cart->coupon->name,
                    'discount_type' => $cart->coupon->discount_type,
                    'discount_value' => $cart->coupon->discount_value,
                ];
            } else {
                $cart->update(['coupon_id' => null]);
            }
        }

        return [
            'id' => $cart->id,
            'session_id' => $cart->session_id,
            'items' => $items,
            'total_quantity' => $totalQuantity,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_amount' => max(0, $subtotal - $discountAmount),
            'applied_coupon' => $appliedCoupon,
        ];
    }

    private function extractSessionId(Request $request): ?string
    {
        $value = $request->header('X-Cart-Session')
            ?? $request->input('session_id')
            ?? $request->query('session_id');

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
