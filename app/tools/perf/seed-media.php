<?php

/**
 * Attaches deterministic placeholder images to the first few content records.
 *
 * The Lighthouse harness needs a page that renders images the way the real site
 * does: without media, every card is text and the audit cannot see an image
 * regression. This fills that gap for a throwaway database (the weekly CI job).
 *
 * It is a measurement fixture, not application code. It refuses to run outside
 * local/testing, and it never overwrites media that already exists.
 *
 *   php tools/perf/seed-media.php --yes
 */

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\TeamMember;
use Illuminate\Contracts\Console\Kernel;

require dirname(__DIR__, 2).'/vendor/autoload.php';

$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment(['local', 'testing'])) {
    fwrite(STDERR, "Refusing to run outside local/testing (APP_ENV={$app->environment()}).\n");
    exit(1);
}

if (! in_array('--yes', $argv, true)) {
    fwrite(STDERR, "This writes placeholder images into the database.\nRe-run with --yes to proceed.\n");
    exit(1);
}

/**
 * A gradient with a few darker bands: enough structure that WebP and JPEG sizes
 * are realistic, without shipping a binary fixture into the repository.
 */
function fixtureImage(int $width, int $height, int $seed): string
{
    $image = imagecreatetruecolor($width, $height);

    for ($y = 0; $y < $height; $y += 8) {
        for ($x = 0; $x < $width; $x += 8) {
            $wave = (int) (40 * sin(($x + $seed * 37) / 120) + 30 * cos(($y + $seed * 53) / 90));
            $shade = max(0, min(255, 110 + $wave + (($x / $width) * 60)));
            imagefilledrectangle(
                $image,
                $x,
                $y,
                $x + 7,
                $y + 7,
                imagecolorallocate($image, $shade, (int) ($shade * 0.86), (int) ($shade * 0.62))
            );
        }
    }

    $path = tempnam(sys_get_temp_dir(), 'perf').'.jpg';
    imagejpeg($image, $path, 82);

    return $path;
}

$attached = 0;

$targets = [
    [CaseStudy::class, 'featured_image', 'published', 3, 1600, 900],
    [BlogPost::class, 'featured_image', 'published', 3, 1600, 900],
    [TeamMember::class, 'photo', 'published', 4, 600, 600],
];

foreach ($targets as [$model, $collection, $scope, $limit, $width, $height]) {
    $records = $model::query()->{$scope}()->orderBy('id')->limit($limit)->get();

    foreach ($records as $index => $record) {
        if ($record->hasMedia($collection)) {
            continue;
        }

        $record->addMedia(fixtureImage($width, $height, $index + 1))
            ->toMediaCollection($collection);

        $attached++;
    }
}

echo "Attached {$attached} fixture image(s).\n";
