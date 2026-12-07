<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'max_discount_amount',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'max_discount_amount' => 'float',
            'min_order_amount' => 'float',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Validate coupon eligibility and compute discount amount for a subtotal.
     */
    public function validateForSubtotal(float $subtotal): array
    {
        $now = now();

        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'Mã khuyến mãi hiện không khả dụng'];
        }
        if ($this->starts_at && $this->starts_at->isAfter($now)) {
            return ['valid' => false, 'message' => 'Mã khuyến mãi chưa đến thời gian áp dụng'];
        }
        if ($this->ends_at && $this->ends_at->isBefore($now)) {
            return ['valid' => false, 'message' => 'Mã khuyến mãi đã hết hạn'];
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'Mã khuyến mãi đã hết lượt sử dụng'];
        }
        if ($subtotal < $this->min_order_amount) {
            return [
                'valid' => false,
                'message' => 'Đơn hàng chưa đạt giá trị tối thiểu ' . number_format($this->min_order_amount, 0, ',', '.') . 'đ',
            ];
        }

        $discount = $this->discount_type === 'percent'
            ? round($subtotal * ($this->discount_value / 100), 2)
            : $this->discount_value;

        if ($this->discount_type === 'percent' && $this->max_discount_amount !== null) {
            $discount = min($discount, $this->max_discount_amount);
        }

        $discount = min($discount, $subtotal);

        return ['valid' => true, 'discount_amount' => $discount, 'message' => 'Áp dụng mã khuyến mãi thành công'];
    }
}
