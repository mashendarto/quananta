<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentBlocks;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use App\Models\Concerns\HasTranslatable;

class Page extends Model implements HasMedia
{
    use HasContentBlocks, HasContentStatus, HasFactory, HasOrdering, HasSlug, InteractsWithMedia, HasTranslatable;

    public $translatable = ['title', 'meta_title', 'meta_description', 'content_blocks'];

    protected $fillable = [
        'title',
        'slug',
        'content_blocks',
        'meta_title',
        'meta_description',
        'og_image',
        'status',
        'author_id',
        'published_at',
        'sort_order',
    ];

    protected $casts = [
        'content_blocks' => 'array',
        'published_at' => 'datetime',
        'status' => Status::class,
        'sort_order' => 'integer',
    ];

    protected $appends = ['seo_title', 'seo_description'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->preventOverwrite()
            ->usingLanguage('id');
    }

    public function getSeoTitleAttribute(): string
    {
        return filled($this->meta_title) ? $this->meta_title : $this->title;
    }

    public function getSeoDescriptionAttribute(): ?string
    {
        return $this->meta_description !== '' ? $this->meta_description : null;
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('og_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return $this->slug === 'home' ? '/' : "/{$this->slug}";
    }
}
