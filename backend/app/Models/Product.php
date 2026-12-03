<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'thumbnail',
        'short_description',
        'description',
        'price',
        'sale_price',
        'stock',
        'sold_count',
        'is_featured',
        'is_active',
    ];

    /**
     * Cast column values to native PHP types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'brand_id'    => 'integer',
            'price'       => 'float',
            'sale_price'  => 'float',
            'stock'       => 'integer',
            'sold_count'  => 'integer',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
        ];
    }

    /** Category that this product belongs to. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Brand that this product belongs to. */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /** Filter only active products (is_active = true). */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}

