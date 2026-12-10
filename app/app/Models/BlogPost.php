<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use App\Models\Concerns\HasTranslatable;
use App\Models\Concerns\ResolvesMediaUrls;
use App\Support\Translations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Image\Enums\Constraint;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class BlogPost extends Model implements HasMedia
{
    use HasContentStatus, HasFactory, HasOrdering, HasSlug, HasTranslatable, InteractsWithMedia, LogsActivity, ResolvesMediaUrls;

    public $translatable = ['title', 'excerpt', 'content', 'category', 'meta_title', 'meta_description'];

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'tags',
        'category',
        'meta_title',
        'meta_description',
        'og_image',
        'status',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'content' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
        'status' => Status::class,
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
        return filled($this->meta_description) ? $this->meta_description : $this->excerpt;
    }

    /**
     * The post body as normalized blocks, for the admin block editor.
     *
     * `content` is a translatable JSON column; this returns the active-locale
     * value with the same fallback the public page uses.
     *
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    public function contentBlocks(): array
    {
        $raw = Translations::unwrap($this->getTranslations('content')) ?? [];

        if (! is_array($raw)) {
            return [];
        }

        return $this->normalizeContentBlocks($raw);
    }

    /**
     * Blocks stored for one locale, without the fallback.
     *
     * The English tab of the editor starts empty when nothing has been saved
     * for English, instead of showing the Indonesian body the public page
     * would fall back to.
     *
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    public function contentBlocksFor(string $locale): array
    {
        $translations = $this->getTranslations('content');

        if (array_is_list($translations)) {
            return $locale === config('app.locale')
                ? $this->normalizeContentBlocks($translations)
                : [];
        }

        $raw = $translations[$locale] ?? [];

        return $this->normalizeContentBlocks(is_array($raw) ? $raw : []);
    }

    /**
     * @param  array<int, mixed>  $raw
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    private function normalizeContentBlocks(array $raw): array
    {
        return array_values(array_map(function ($block): array {
            $block = is_array($block) ? $block : [];

            return [
                'id' => is_string($block['id'] ?? null) && $block['id'] !== ''
                    ? $block['id']
                    : (string) Str::ulid(),
                'type' => (string) ($block['type'] ?? ''),
                'data' => is_array($block['data'] ?? null) ? $block['data'] : [],
            ];
        }, $raw));
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->width(800, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(82);

        // The Wawasan listing renders 16:9 frames (featured 840×473, grid cards
        // 400×225). A 640×360 crop at quality 65 is still 1.6x the 400px card
        // and lands near 20 kB; the 3:2 'card' would ship pixels the 16:9 slot
        // discards. Falls back to 'card' for media uploaded before this existed.
        $this->addMediaConversion('card-wide')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->fit(Fit::Crop, 640, 360)
            ->format('webp')
            ->quality(65);

        $this->addMediaConversion('hero')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->width(1600, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(82);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return "/blog/{$this->slug}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('blog_post');
    }
}
