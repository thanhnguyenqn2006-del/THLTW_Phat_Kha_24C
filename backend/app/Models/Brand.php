<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'slug',
        'logo',
        'description',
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
            'is_active' => 'boolean',
        ];
    }

    /** Products belonging to this brand. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** Filter only active brands (is_active = true). */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
}

