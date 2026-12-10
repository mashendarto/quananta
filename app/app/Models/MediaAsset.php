<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * One reusable image in the admin media library.
 *
 * The picker writes the file's public URL into the content field that uses it
 * (page OG image, image block, gallery item). The file itself intentionally
 * lives on its own row so it can be picked again elsewhere without uploading
 * a second copy.
 */
class MediaAsset extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['name', 'alt'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('library')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // The picker shows a grid of ~200 px cards, so 480 px covers a 2x
        // display without shipping the original upload to every open dialog.
        $this->addMediaConversion('thumb')
            ->performOnCollections('library')
            ->nonQueued()
            ->fit(Fit::Crop, 480, 360)
            ->format('webp')
            ->quality(72);
    }

    /**
     * Public URL of the original file, or an empty string when nothing is
     * attached yet (a row is created before its file is stored).
     *
     * The value is stored root-relative (`/storage/…`) when it belongs to this
     * app, so a page rendered on any host keeps working; an absolute URL is
     * kept as-is for files served from another domain.
     */
    public function getUrlAttribute(): string
    {
        return $this->normalizeUrl($this->getFirstMediaUrl('library'));
    }

    public function getThumbUrlAttribute(): string
    {
        $media = $this->getFirstMedia('library');

        // getAvailableUrl falls back to the original when the conversion has
        // not been generated, instead of 404ing on a path that does not exist.
        return $media
            ? ($this->normalizeUrl($media->getAvailableUrl(['thumb'])) ?: $this->url)
            : '';
    }

    /**
     * Keep this app's files root-relative (`/storage/…`) and leave any other
     * absolute URL untouched, so the admin works on whatever host it is served
     * from (and stays inside the `img-src 'self'` CSP).
     */
    private function normalizeUrl(string $url): string
    {
        $appUrl = rtrim((string) config('app.url'), '/');

        if ($url !== '' && $appUrl !== '' && str_starts_with($url, $appUrl.'/')) {
            return substr($url, strlen($appUrl));
        }

        return $url;
    }

    /**
     * Name shown in the picker takes the explicit label, then the uploaded
     * file name, then a neutral fallback.
     */
    public function getDisplayNameAttribute(): string
    {
        if (filled($this->name)) {
            return $this->name;
        }

        $file = $this->getFirstMedia('library');

        return $file?->file_name ?: 'Tanpa nama';
    }

    /**
     * How many content records point at this file's URL.
     *
     * Content fields store URLs (page share image, block image, gallery item),
     * not IDs, so this is a LIKE scan across the columns that keep block JSON.
     * It powers the delete warning, not an integrity guarantee.
     */
    public function usageCount(): int
    {
        $url = $this->url;

        if ($url === '') {
            return 0;
        }

        $like = '%'.$url.'%';

        return Page::query()
            ->where(fn ($query) => $query->where('og_image', $url)->orWhere('content_blocks', 'like', $like))
            ->count()
            + Service::query()->where('full_content', 'like', $like)->count()
            + BlogPost::query()->where('content', 'like', $like)->count();
    }

    /**
     * Shape returned by the picker JSON endpoint.
     *
     * @return array{id: int, url: string, thumb: string, alt: string, name: string}
     */
    public function toPickerArray(): array
    {
        return [
            'id' => $this->getKey(),
            'url' => $this->url,
            'thumb' => $this->thumb_url,
            'alt' => (string) $this->alt,
            'name' => $this->display_name,
        ];
    }
}
