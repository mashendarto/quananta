<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\TeamMember;

/**
 * The only models and collections an admin upload may attach to.
 *
 * This is an allowlist, not a discovery mechanism: a request that names an
 * arbitrary model class must never reach the container. The model type is the
 * union of the three content models on purpose — it tells static analysis that
 * `addMediaFromRequest()` exists on whatever comes back.
 */
class MediaTargets
{
    /**
     * @return array<string, array{model: class-string<BlogPost|CaseStudy|TeamMember>, collections: array<string, bool>}>
     */
    public static function all(): array
    {
        return [
            'blog-post' => [
                'model' => BlogPost::class,
                'collections' => ['featured_image' => true],
            ],
            'case-study' => [
                'model' => CaseStudy::class,
                'collections' => ['featured_image' => true, 'gallery' => false],
            ],
            'team-member' => [
                'model' => TeamMember::class,
                'collections' => ['photo' => true],
            ],
        ];
    }

    /**
     * @return array{model: class-string<BlogPost|CaseStudy|TeamMember>, collections: array<string, bool>}|null
     */
    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function allowsCollection(string $key, string $collection): bool
    {
        return isset(self::get($key)['collections'][$collection]);
    }
}
