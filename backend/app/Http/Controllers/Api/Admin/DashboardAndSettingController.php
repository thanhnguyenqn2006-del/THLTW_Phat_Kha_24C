<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardAndSettingController extends ApiController
{
    /**
     * Get back-office dashboard statistics.
     */
    public function dashboard(): JsonResponse
    {
        $revenue = (float) Order::where('status', 'completed')->sum('total_amount');

        return $this->successResponse([
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('stock', '<=', 5)->orderBy('stock')->limit(5)->get(['id', 'name', 'sku', 'stock']),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_revenue' => $revenue,
            'total_members' => User::where('role', 'member')->count(),
            'new_contacts' => Contact::where('status', 'new')->count(),
            'recent_orders' => Order::latest('id')->limit(5)->get(['id', 'order_code', 'customer_name', 'total_amount', 'status', 'created_at']),
        ], 'Lấy thống kê tổng quan thành công');
    }

    /**
     * Get all website settings (FUNC-ADM-CONFIG-01).
     */
    public function getSettings(): JsonResponse
    {
        $settings = Setting::query()->orderBy('group')->orderBy('id')->get();

        return $this->successResponse([
            'items' => $settings,
            'map' => $settings->pluck('value', 'key'),
        ], 'Lấy cấu hình website thành công');
    }

    /**
     * Update website settings in batch (FUNC-ADM-CONFIG-01).
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string', 'max:100'],
            'settings.*.value' => ['nullable', 'string'],
            'settings.*.group' => ['nullable', 'string', 'max:50'],
        ]);

        foreach ($data['settings'] as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'value' => $item['value'] ?? null,
                    'group' => $item['group'] ?? 'general',
                ]
            );
        }

        return $this->successResponse(
            Setting::query()->pluck('value', 'key'),
            'Cập nhật cấu hình website thành công'
        );
    }
}
