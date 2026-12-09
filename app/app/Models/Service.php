<?php

namespace App\Models;

use App\Enums\Status;
use App\Models\Concerns\HasContentStatus;
use App\Models\Concerns\HasOrdering;
use App\Models\Concerns\HasTranslatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property int $sort_order
 */
class Service extends Model
{
    use HasContentStatus, HasFactory, HasOrdering, HasSlug, HasTranslatable, LogsActivity;

    public $translatable = ['title', 'short_description', 'full_content', 'meta_title', 'meta_description'];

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
        'sort_order',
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
        return filled($this->meta_title) ? $this->meta_title : $this->title;
    }

    public function getSeoDescriptionAttribute(): ?string
    {
        return filled($this->meta_description) ? $this->meta_description : $this->short_description;
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function caseStudies(): BelongsToMany
    {
        return $this->belongsToMany(CaseStudy::class, 'case_study_service');
    }

    /**
     * Normalized content blocks from the translated `full_content` column.
     *
     * @return array<int, array{id: string, type: string, data: array<string, mixed>}>
     */
    public function contentBlocks(): array
    {
        // full_content is cast to array and translated by Spatie, so the
        // attribute is always a decoded array here — never a JSON string.
        $raw = $this->full_content ?? [];

        return collect($raw)
            ->filter(fn ($block) => is_array($block) && is_string($block['type'] ?? null) && $block['type'] !== '')
            ->values()
            ->map(fn (array $block) => [
                'id' => is_string($block['id'] ?? null) && $block['id'] !== ''
                    ? $block['id']
                    : (string) Str::ulid(),
                'type' => $block['type'],
                'data' => is_array($block['data'] ?? null) ? $block['data'] : [],
            ])
            ->all();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return "/layanan/{$this->slug}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('service');
    }
}
