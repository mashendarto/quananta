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

    public $translatable = ['title', 'description', 'results', 'meta_title', 'meta_description'];

    protected $fillable = [
        'title',
        'slug',
        'description',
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

        // The listing crops the 3:2 photo into a short 2.4:1 band (h-40), so the
        // full frame cannot be seen there. Sending a pre-cropped, narrower file
        // for that slot cuts the first card from 76 kB to ~25 kB — the listing
        // image is the LCP element on mobile. Detail pages keep the 3:2 'card'.
        $this->addMediaConversion('card-wide')
            ->performOnCollections('featured_image')
            ->nonQueued()
            ->fit(Fit::Crop, 720, 300)
            ->format('webp')
            ->quality(70);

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
