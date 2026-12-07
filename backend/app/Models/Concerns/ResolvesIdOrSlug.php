<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait ResolvesIdOrSlug
{
    /**
     * Match either numeric id or slug for detail endpoints.
     */
    public function scopeByIdOrSlug(Builder $query, string $identifier): void
    {
        $query->where(function (Builder $nested) use ($identifier) {
            if (is_numeric($identifier)) {
                $nested->where('id', (int) $identifier)->orWhere('slug', $identifier);
            } else {
                $nested->where('slug', $identifier);
            }
        });
    }
}

