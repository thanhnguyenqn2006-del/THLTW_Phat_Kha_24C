<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends ApiController
{
    private const ALLOWED_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function index(Request $request): JsonResponse
    {
        $query = Order::query()
            ->with('user:id,name,email')
            ->withCount('items')
            ->orderByDesc('id');

        $this->applyKeyword($query, $request, ['order_code', 'customer_name', 'customer_phone', 'customer_email']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->query('from_date'));
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->query('to_date'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user:id,name,email,phone', 'items.product:id,name,slug,thumbnail', 'statusHistories.actor:id,name'])
            ->find($id);

        if (!$order) {
            return $this->errorResponse('Không tìm thấy đơn hàng.', 404);
        }

        return $this->successResponse($order);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['confirmed', 'shipping', 'completed', 'cancelled'])],
            'payment_status' => ['nullable', Rule::in(['unpaid', 'paid', 'refunded'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->transitionOrder($request, $id, $data['status'], $data['note'] ?? null, $data['payment_status'] ?? null);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        return $this->transitionOrder($request, $id, 'cancelled', $data['cancel_reason'], null);
    }

    private function transitionOrder(Request $request, int $id, string $targetStatus, ?string $note, ?string $paymentStatus): JsonResponse
    {
        $order = Order::find($id);
        if (!$order) {
            return $this->errorResponse('Không tìm thấy đơn hàng.', 404);
        }

        $allowed = self::ALLOWED_TRANSITIONS[$order->status] ?? [];
        if (!in_array($targetStatus, $allowed, true)) {
            $fromLabel = Order::STATUS_LABELS[$order->status] ?? $order->status;
            $toLabel = Order::STATUS_LABELS[$targetStatus] ?? $targetStatus;
            return $this->errorResponse("Không thể chuyển trạng thái từ \"{$fromLabel}\" sang \"{$toLabel}\".", 422);
        }

        $updated = DB::transaction(function () use ($order, $targetStatus, $note, $paymentStatus, $request) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            $previousStatus = $lockedOrder->status;

            if ($targetStatus === 'cancelled') {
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
            }

            $updates = ['status' => $targetStatus];
            if ($paymentStatus !== null) {
                $updates['payment_status'] = $paymentStatus;
            } elseif ($targetStatus === 'completed') {
                $updates['payment_status'] = 'paid';
            }

            if ($targetStatus === 'cancelled') {
                $updates['cancel_reason'] = $note ?? 'Quản trị viên hủy đơn hàng';
                $updates['cancelled_at'] = now();
            }

            $lockedOrder->update($updates);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'user_id' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $targetStatus,
                'note' => $note ?? 'Cập nhật trạng thái đơn hàng',
            ]);

            return $lockedOrder->fresh(['items', 'statusHistories.actor:id,name']);
        });

        return $this->successResponse($updated, 'Cập nhật trạng thái đơn hàng thành công');
    }
}
