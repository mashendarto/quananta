<?php

namespace App\Models\Concerns;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;

trait HasContentStatus
{
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', Status::ACTIVE->value);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', Status::DRAFT->value);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', Status::ARCHIVED->value);
    }

    public function isPublished(): bool
    {
        return $this->status === Status::ACTIVE;
    }

    public function isDraft(): bool
    {
        return $this->status === Status::DRAFT;
    }

    public function isArchived(): bool
    {
        return $this->status === Status::ARCHIVED;
    }
}
