<?php

namespace App\Models\Concerns;

/**
 * Resolves a public URL for the first item in a media collection.
 *
 * getFirstMediaUrl($collection, $conversion) does NOT fall back: if the
 * conversion is registered but its file was never generated (queued conversion
 * that has not run yet, a deploy that skipped medialibrary:regenerate, or an
 * upload that failed), it still returns the conversion path and the browser
 * gets a 404. getAvailableUrl() checks the media's generated_conversions map
 * first and falls back to the original file, so a missing conversion degrades
 * to the larger original instead of a broken image.
 */
trait ResolvesMediaUrls
{
    /**
     * @param  string  ...$conversions  Preferred conversions, best first.
     */
    public function firstMediaUrl(string $collection, string ...$conversions): string
    {
        $media = $this->getFirstMedia($collection);

        return $media ? $media->getAvailableUrl($conversions) : '';
    }

    /**
     * Builds a srcset from conversions that all exist, or an empty string.
     *
     * A partial ladder is worse than none: if only the 800px file exists and
     * srcset advertises it for a 1280px slot, the browser has no larger
     * candidate to choose and renders it soft. Returning '' leaves the plain
     * src (already fallback-safe) in charge.
     *
     * @param  array<string, int>  $widthsByConversion  Conversion name => intrinsic width.
     */
    public function mediaSrcset(string $collection, array $widthsByConversion): string
    {
        $media = $this->getFirstMedia($collection);

        if (! $media) {
            return '';
        }

        $sources = [];

        foreach ($widthsByConversion as $conversion => $width) {
            if (! $media->hasGeneratedConversion($conversion)) {
                return '';
            }

            $sources[] = $media->getUrl($conversion).' '.$width.'w';
        }

        return implode(', ', $sources);
    }
}
