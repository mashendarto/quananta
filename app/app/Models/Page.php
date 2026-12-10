<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentBlocks;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use App\Models\Concerns\HasTranslatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Page extends Model implements HasMedia
{
    /**
     * Pages that use the legal template (date line, table of contents, contact
     * band). Kept in one place so adding a policy page never forks the view.
     *
     * @var list<string>
     */
    public const LEGAL_SLUGS = ['privacy', 'terms'];

    use HasContentBlocks, HasContentStatus, HasFactory, HasOrdering, HasSlug, HasTranslatable, InteractsWithMedia;

    public $translatable = ['title', 'excerpt', 'meta_title', 'meta_description', 'content_blocks'];

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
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

    public function isLegal(): bool
    {
        return in_array($this->slug, self::LEGAL_SLUGS, true);
    }

    public function getSeoTitleAttribute(): string
    {
        return filled($this->meta_title) ? $this->meta_title : $this->title;
    }

    public function getSeoDescriptionAttribute(): ?string
    {
        return $this->meta_description !== '' ? $this->meta_description : null;
    }

    /**
     * Absolute URL for the share image, or null when the page has none.
     *
     * The picker stores a root-relative `/storage/…` path, and a URL typed by
     * hand may already be absolute, so both are accepted.
     */
    public function ogImageUrl(): ?string
    {
        $value = trim((string) $this->og_image);

        if ($value === '') {
            return null;
        }

        return Str::startsWith($value, ['http://', 'https://', '//']) ? $value : url($value);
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
