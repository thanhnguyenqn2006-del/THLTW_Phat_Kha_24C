<?php

namespace App\Models;

use App\Models\Concerns\ResolvesIdOrSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use ResolvesIdOrSlug;
    /** @var list<string> */
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'image',
        'description',
        'sort_order',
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
            'parent_id'   => 'integer',
            'sort_order'  => 'integer',
            'is_featured' => 'boolean',
            'is_active'   => 'boolean',
        ];
    }

    /** Parent category relationship. */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /** Child categories relationship. */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /** Products belonging to this category. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** Filter only active categories (is_active = true). */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}

