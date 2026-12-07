<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Coupon::query()->withCount('orders')->orderByDesc('id');
        $this->applyKeyword($query, $request, ['code', 'name', 'description']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateCoupon($request);
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $data['is_active'] ?? true;
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;

        return $this->successResponse(Coupon::create($data), 'Thêm mã khuyến mãi thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $coupon = Coupon::withCount('orders')->find($id);
        if (!$coupon) {
            return $this->errorResponse('Không tìm thấy mã khuyến mãi.', 404);
        }

        return $this->successResponse($coupon);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $coupon = Coupon::find($id);
        if (!$coupon) {
            return $this->errorResponse('Không tìm thấy mã khuyến mãi.', 404);
        }

        $data = $this->validateCoupon($request, $id);
        $data['code'] = strtoupper(trim($data['code']));
        $coupon->update($data);

        return $this->successResponse($coupon->fresh(), 'Cập nhật mã khuyến mãi thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $coupon = Coupon::withCount('orders')->find($id);
        if (!$coupon) {
            return $this->errorResponse('Không tìm thấy mã khuyến mãi.', 404);
        }

        if ($coupon->orders_count > 0) {
            return $this->errorResponse("Không thể xóa mã khuyến mãi đã áp dụng cho {$coupon->orders_count} đơn hàng.", 422);
        }

        $coupon->delete();

        return $this->successResponse(null, 'Xóa mã khuyến mãi thành công');
    }

    private function validateCoupon(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'gt:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
