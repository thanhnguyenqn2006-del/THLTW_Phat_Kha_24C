<?php

namespace App\Http\Controllers\Api;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends ApiController
{
    public function __construct(private readonly CartController $cartController)
    {
    }

    /**
     * Validate and apply a coupon code to current cart or subtotal (FUNC-ORDER-02).
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
        ]);

        $coupon = Coupon::where('code', strtoupper(trim($data['code'])))->first();
        if ($coupon === null) {
            return $this->errorResponse('Mã khuyến mãi không tồn tại.', 404);
        }

        $cart = $this->cartController->resolveCart($request, false);
        $subtotal = $data['subtotal'] ?? null;

        if ($subtotal === null && $cart !== null) {
            $formatted = $this->cartController->formatCart($cart);
            $subtotal = $formatted['subtotal'];
        }

        $subtotal = (float) ($subtotal ?? 0);
        $check = $coupon->validateForSubtotal($subtotal);

        if (!$check['valid']) {
            return $this->errorResponse($check['message'], 422);
        }

        if ($cart !== null) {
            $cart->update(['coupon_id' => $coupon->id]);
        }

        return $this->successResponse([
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'name' => $coupon->name,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
            ],
            'subtotal' => $subtotal,
            'discount_amount' => $check['discount_amount'],
            'total_amount' => max(0, $subtotal - $check['discount_amount']),
        ], $check['message']);
    }

    /**
     * Create order from cart or submitted items, deduct stock, clear cart (FUNC-ORDER-01).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(['cod', 'bank_transfer', 'vnpay', 'momo'])],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.product_id' => ['required_with:items', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
        ]);

        $user = Auth::guard('sanctum')->user();
        $cart = $this->cartController->resolveCart($request, false);

        $requestedItems = $data['items'] ?? null;
        if ($requestedItems === null) {
            if ($cart === null || $cart->items()->count() === 0) {
                return $this->errorResponse('Giỏ hàng đang trống, không thể đặt hàng.', 422);
            }
            $requestedItems = $cart->items()
                ->get(['product_id', 'quantity'])
                ->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => $i->quantity])
                ->all();
        }

        try {
            $order = DB::transaction(function () use ($data, $requestedItems, $user, $cart) {
                $subtotal = 0.0;
                $orderLines = [];

                foreach ($requestedItems as $line) {
                    $product = Product::query()->active()->lockForUpdate()->find($line['product_id']);
                    if ($product === null) {
                        abort(response()->json([
                            'success' => false,
                            'message' => "Sản phẩm #{$line['product_id']} không tồn tại hoặc đã ngừng bán.",
                            'data' => null,
                        ], 422));
                    }

                    $qty = (int) $line['quantity'];
                    if ($product->stock < $qty) {
                        abort(response()->json([
                            'success' => false,
                            'message' => "Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} trong kho.",
                            'data' => null,
                        ], 422));
                    }

                    $unitPrice = (float) ($product->sale_price ?? $product->price);
                    $lineTotal = $unitPrice * $qty;
                    $subtotal += $lineTotal;

                    $product->decrement('stock', $qty);
                    $product->increment('sold_count', $qty);

                    $orderLines[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_thumbnail' => $product->thumbnail,
                        'unit_price' => $unitPrice,
                        'quantity' => $qty,
                        'total_price' => $lineTotal,
                    ];
                }

                $coupon = null;
                $discountAmount = 0.0;

                if (!empty($data['coupon_code'])) {
                    $coupon = Coupon::lockForUpdate()
                        ->where('code', strtoupper(trim($data['coupon_code'])))
                        ->first();
                    if ($coupon === null) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Mã khuyến mãi không tồn tại.',
                            'data' => null,
                        ], 422));
                    }
                } elseif ($cart?->coupon_id) {
                    $coupon = Coupon::lockForUpdate()->find($cart->coupon_id);
                }

                if ($coupon !== null) {
                    $check = $coupon->validateForSubtotal($subtotal);
                    if (!$check['valid']) {
                        abort(response()->json([
                            'success' => false,
                            'message' => $check['message'],
                            'data' => null,
                        ], 422));
                    }
                    $discountAmount = $check['discount_amount'];
                    $coupon->increment('used_count');
                }

                $shippingFee = (float) ($data['shipping_fee'] ?? 0);
                $totalAmount = max(0, $subtotal - $discountAmount + $shippingFee);

                $order = Order::create([
                    'order_code' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => $user?->id,
                    'coupon_id' => $coupon?->id,
                    'coupon_code' => $coupon?->code,
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'] ?? $user?->email,
                    'customer_phone' => $data['customer_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'note' => $data['note'] ?? null,
                    'payment_method' => $data['payment_method'],
                    'payment_status' => 'unpaid',
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'shipping_fee' => $shippingFee,
                    'total_amount' => $totalAmount,
                ]);

                foreach ($orderLines as $orderLine) {
                    OrderItem::create(array_merge($orderLine, ['order_id' => $order->id]));
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => $user?->id,
                    'from_status' => null,
                    'to_status' => 'pending',
                    'note' => 'Khách hàng đặt hàng thành công',
                ]);

                if ($cart !== null && !isset($data['items'])) {
                    $cart->items()->delete();
                    $cart->update(['coupon_id' => null]);
                }

                return $order->load(['items', 'statusHistories']);
            });
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        }

        return $this->successResponse($order, 'Đặt hàng thành công', 201);
    }

    /**
     * Get order history for authenticated member (FUNC-ORDER-03).
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $this->resolvePerPage($request, 10);
        $query = Order::query()
            ->where('user_id', $request->user()->id)
            ->withCount('items')
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return $this->paginatedResponse($query->paginate($perPage), 'Lấy lịch sử đơn hàng thành công');
    }

    /**
     * Get single order detail for authenticated member (FUNC-ORDER-04).
     */
    public function show(Request $request, string $orderCodeOrId): JsonResponse
    {
        $order = $this->findMemberOrder($request->user()->id, $orderCodeOrId);

        if ($order === null) {
            return $this->errorResponse('Không tìm thấy đơn hàng.', 404);
        }

        $order->load(['items.product:id,name,slug,thumbnail', 'statusHistories']);

        return $this->successResponse($order, 'Lấy chi tiết đơn hàng thành công');
    }

    /**
     * Cancel an order while status is still `pending` ("Chờ xác nhận") (FUNC-ORDER-05).
     */
    public function cancel(Request $request, string $orderCodeOrId): JsonResponse
    {
        $data = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $order = $this->findMemberOrder($request->user()->id, $orderCodeOrId);

        if ($order === null) {
            return $this->errorResponse('Không tìm thấy đơn hàng.', 404);
        }

        if ($order->status !== 'pending') {
            return $this->errorResponse('Chỉ có thể hủy đơn hàng khi đang ở trạng thái Chờ xác nhận.', 422);
        }

        $updated = DB::transaction(function () use ($order, $request, $data) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            foreach ($lockedOrder->items as $item) {
                if ($item->product_id) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                        $product->update([
                            'sold_count' => max(0, $product->sold_count - $item->quantity),
                        ]);
                    }
                }
            }

            $reason = $data['cancel_reason'] ?? 'Thành viên tự hủy đơn hàng';

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancel_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'user_id' => $request->user()->id,
                'from_status' => 'pending',
                'to_status' => 'cancelled',
                'note' => $reason,
            ]);

            return $lockedOrder->fresh(['items', 'statusHistories']);
        });

        return $this->successResponse($updated, 'Đã hủy đơn hàng thành công');
    }

    private function findMemberOrder(int $userId, string $orderCodeOrId): ?Order
    {
        $query = Order::query()->where('user_id', $userId);

        if (ctype_digit($orderCodeOrId)) {
            $byId = (clone $query)->where('id', (int) $orderCodeOrId)->first();
            if ($byId !== null) {
                return $byId;
            }
        }

        return $query->where('order_code', $orderCodeOrId)->first();
    }
}
