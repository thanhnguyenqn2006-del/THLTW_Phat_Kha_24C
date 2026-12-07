<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'reason',
        'partner_name',
        'note',
        'created_by',
        'total_quantity',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'created_by' => 'integer',
            'total_quantity' => 'integer',
            'total_amount' => 'float',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockVoucherItem::class);
    }
}
