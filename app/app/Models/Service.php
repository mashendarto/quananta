<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory, HasContentStatus, HasOrdering, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'icon',
        'short_description',
        'full_content',
        'meta_title',
        'meta_description',
        'og_image',
        'status',
        'author_id',
        'published_at',
    ];

    protected $casts = [
        'full_content' => 'array',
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
        return $this->meta_title ?? $this->title;
    }

    public function getSeoDescriptionAttribute(): ?string
    {
        return $this->meta_description ?? $this->short_description;
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function caseStudies(): BelongsToMany
    {
        return $this->belongsToMany(CaseStudy::class, 'case_study_service');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return "/layanan/{$this->slug}";
    }
}
