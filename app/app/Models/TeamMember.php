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
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Image\Enums\Constraint;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property int $sort_order
 */
class TeamMember extends Model implements HasMedia
{
    use HasContentStatus, HasFactory, HasOrdering, HasSlug, HasTranslatable, InteractsWithMedia, LogsActivity, ResolvesMediaUrls;

    public $translatable = ['role', 'bio'];

    protected $fillable = [
        'name',
        'slug',
        'role',
        'bio',
        'linkedin_url',
        'status',
        'sort_order',
        'author_id',
    ];

    protected $casts = [
        'status' => Status::class,
    ];

    protected $appends = ['seo_title', 'seo_description'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->preventOverwrite()
            ->usingLanguage('id');
    }

    public function getSeoTitleAttribute(): string
    {
        return $this->name;
    }

    public function getSeoDescriptionAttribute(): ?string
    {
        return $this->bio;
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Legacy circle portrait: rendered at 96-128 CSS pixels, so 256 covers
        // 2x displays. Kept so any surface still asking for `avatar` does not
        // break; the redesigned team grid uses `portrait` below.
        $this->addMediaConversion('avatar')
            ->performOnCollections('photo')
            ->nonQueued()
            ->width(256, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(82);

        // Editorial 4:5 portrait. The card slot runs 272 CSS px wide at four
        // columns and 472 px at two, so 640 covers the widest slot at 2x. The
        // grid crops with object-cover; the file keeps the upload's aspect.
        $this->addMediaConversion('portrait')
            ->performOnCollections('photo')
            ->nonQueued()
            ->width(640, [Constraint::PreserveAspectRatio, Constraint::DoNotUpsize])
            ->format('webp')
            ->quality(78);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('team_member');
    }
}
