<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Product;
use App\Models\StockVoucher;
use App\Models\StockVoucherItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockController extends ApiController
{
    /**
     * List stock import/export vouchers and current product inventory (FUNC-ADM-STOCK-03).
     */
    public function index(Request $request): JsonResponse
    {
        $query = StockVoucher::query()
            ->with('creator:id,name')
            ->withCount('items')
            ->orderByDesc('id');

        $this->applyKeyword($query, $request, ['code', 'reason', 'partner_name']);

        if ($request->filled('type')) {
            $query->where('type', $request->query('type'));
        }

        $vouchers = $query->paginate($this->resolvePerPage($request, 12));

        $inventory = Product::query()
            ->select(['id', 'name', 'sku', 'stock', 'sold_count', 'is_active'])
            ->orderBy('stock')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy lịch sử nhập/xuất và tồn kho thành công',
            'data' => $vouchers->items(),
            'meta' => [
                'current_page' => $vouchers->currentPage(),
                'per_page' => $vouchers->perPage(),
                'total' => $vouchers->total(),
                'last_page' => $vouchers->lastPage(),
            ],
            'inventory' => $inventory,
        ]);
    }

    /**
     * Get detail of a single stock voucher.
     */
    public function show(int $id): JsonResponse
    {
        $voucher = StockVoucher::with(['creator:id,name', 'items.product:id,name,sku,stock'])->find($id);
        if (!$voucher) {
            return $this->errorResponse('Không tìm thấy phiếu kho.', 404);
        }

        return $this->successResponse($voucher);
    }

    /**
     * Create stock import voucher and increase product stock (FUNC-ADM-STOCK-01).
     */
    public function import(Request $request): JsonResponse
    {
        return $this->createVoucher($request, 'import');
    }

    /**
     * Create stock export voucher and decrease product stock (FUNC-ADM-STOCK-02).
     */
    public function export(Request $request): JsonResponse
    {
        return $this->createVoucher($request, 'export');
    }

    private function createVoucher(Request $request, string $type): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
            'partner_name' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $voucher = DB::transaction(function () use ($data, $type, $request) {
            $totalQuantity = 0;
            $totalAmount = 0.0;
            $lines = [];

            foreach ($data['items'] as $line) {
                $product = Product::lockForUpdate()->findOrFail($line['product_id']);
                $qty = (int) $line['quantity'];
                $unitCost = (float) ($line['unit_cost'] ?? 0);

                if ($type === 'export' && $product->stock < $qty) {
                    abort(response()->json([
                        'success' => false,
                        'message' => "Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} trong kho, không đủ để xuất {$qty}.",
                        'data' => null,
                    ], 422));
                }

                if ($type === 'import') {
                    $product->increment('stock', $qty);
                } else {
                    $product->decrement('stock', $qty);
                }

                $lineTotal = $qty * $unitCost;
                $totalQuantity += $qty;
                $totalAmount += $lineTotal;

                $lines[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'total_cost' => $lineTotal,
                ];
            }

            $prefix = $type === 'import' ? 'PN' : 'PX';
            $voucher = StockVoucher::create([
                'code' => $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'type' => $type,
                'reason' => $data['reason'],
                'partner_name' => $data['partner_name'] ?? null,
                'note' => $data['note'] ?? null,
                'created_by' => $request->user()->id,
                'total_quantity' => $totalQuantity,
                'total_amount' => $totalAmount,
            ]);

            foreach ($lines as $line) {
                StockVoucherItem::create(array_merge($line, ['stock_voucher_id' => $voucher->id]));
            }

            return $voucher->load(['creator:id,name', 'items.product:id,name,sku,stock']);
        });

        $msg = $type === 'import' ? 'Tạo phiếu nhập kho thành công' : 'Tạo phiếu xuất kho thành công';

        return $this->successResponse($voucher, $msg, 201);
    }
}
