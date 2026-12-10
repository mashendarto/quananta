<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $sort_order
 *
 * @mixin Model
 */
trait HasOrdering
{
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order', 'asc');
    }

    public function getNextSortOrder(): int
    {
        return (int) static::max('sort_order') + 1;
    }
}
