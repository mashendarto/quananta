<?php

namespace App\Observers;

use App\Support\ContentCache;
use Illuminate\Database\Eloquent\Model;

/**
 * Invalidates the public content cache whenever content changes.
 *
 * Registered on the public content models (Service, CaseStudy, BlogPost,
 * TeamMember, Page) and on Media, because adding or replacing an image changes
 * what getFirstMediaUrl() returns even though the owning model is untouched.
 */
class ContentCacheObserver
{
    public function __construct(private readonly ContentCache $cache) {}

    public function saved(Model $model): void
    {
        $this->cache->bump();
    }

    public function deleted(Model $model): void
    {
        $this->cache->bump();
    }

    public function restored(Model $model): void
    {
        $this->cache->bump();
    }
}
