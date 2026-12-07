<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockVoucherItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_voucher_id',
        'product_id',
        'quantity',
        'unit_cost',
        'total_cost',
    ];

    protected function casts(): array
    {
        return [
            'stock_voucher_id' => 'integer',
            'product_id' => 'integer',
            'quantity' => 'integer',
            'unit_cost' => 'float',
            'total_cost' => 'float',
        ];
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(StockVoucher::class, 'stock_voucher_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
