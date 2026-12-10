<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use App\Models\Concerns\HasTranslatable;
use App\Models\Concerns\ResolvesMediaUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

class CaseStudy extends Model implements HasMedia
{
    use HasContentStatus, HasFactory, HasOrdering, HasSlug, HasTranslatable, InteractsWithMedia, LogsActivity, ResolvesMediaUrls;

    public $translatable = ['title', 'description', 'summary', 'body', 'results', 'meta_title', 'meta_description'];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'summary',
        'body',
        'results',
        'client_name',
        'project_duration',
        'project_value',
        'meta_title',
        'meta_description',
        'og_image',
        'status',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'results' => 'array',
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
        return filled($this->meta_description) ? $this->meta_description : $this->description;
    }

    /**
     * Hero summary. Falls back to the first 220 characters of the description
     * for records created before the dedicated field existed.
     */
    public function getHeroSummaryAttribute(): ?string
    {
        if (filled($this->summary)) {
            return $this->summary;
        }

        return filled($this->description) ? Str::limit($this->description, 220) : null;
    }

    /**
     * The story is plain CMS text; blank lines separate paragraphs.
     *
     * @return list<string>
     */
    public function bodyParagraphs(): array
    {
        // Records created before the story field existed only have a
        // description, so fall back to it rather than showing an empty article.
        $body = filled($this->body) ? $this->body : $this->description;

        if (! is_string($body) || trim($body) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\R\s*\R/', $body) ?: [])
        ));
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'case_study_service');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('gallery')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')
            ->performOnCollections('featured_image', 'gallery')
            ->nonQueued()
            ->width(800, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(82);

        // The listing shows the featured photo at 3:2 (three columns at 373px on
        // desktop, full width on phones). 640px is still ~1.7x the desktop slot
        // and ~1.8x a 350px phone card; at quality 65 each file lands around
        // 45 kB. The 800px 'card' pushed the three-card listing past its byte
        // ceiling, and the retired 'card-wide' band was 2.4:1 and cropped this
        // layout.
        $this->addMediaConversion('card-frame')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->fit(Fit::Crop, 640, 427)
            ->format('webp')
            ->quality(65);

        $this->addMediaConversion('hero')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->width(1600, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(82);

        // Detail-page lead photograph: 3:2 at the prose column's width (773px
        // at 1440). 1000px covers the 2x pixel density of a phone column and
        // stays sharp on desktop; larger files pushed the text LCP past budget
        // on a simulated 4G link because every byte competes with the webfonts.
        $this->addMediaConversion('lead')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->fit(Fit::Crop, 1000, 667)
            ->format('webp')
            ->quality(72);

        // Gallery frames: fixed 3:2, small enough to stay lazy. 720px is
        // ~2x the 373px desktop column and covers a full-width phone column.
        $this->addMediaConversion('frame')
            ->performOnCollections('gallery')
            ->nonQueued()
            ->fit(Fit::Crop, 720, 480)
            ->format('webp')
            ->quality(72);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return "/studi-kasus/{$this->slug}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('case_study');
    }
}
