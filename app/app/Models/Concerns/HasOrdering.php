<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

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

    public function moveUp(): bool
    {
        $previous = static::where('sort_order', '<', $this->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if (!$previous) {
            return false;
        }

        $this->swapSortOrder($previous);
        return true;
    }

    public function moveDown(): bool
    {
        $next = static::where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if (!$next) {
            return false;
        }

        $this->swapSortOrder($next);
        return true;
    }

    protected function swapSortOrder(Model $other): void
    {
        $this->sort_order = $other->sort_order;
        $other->sort_order = $this->getOriginal('sort_order');
        $this->save();
        $other->save();
    }
}