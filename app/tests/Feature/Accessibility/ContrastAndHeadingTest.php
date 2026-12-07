<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\TeamMember;

/**
 * Contrast and heading-order guards.
 *
 * These cover the two findings the Lighthouse baseline surfaced on Task 3.2 and
 * that were left open for Task 3.3. They are here so the regression is caught by
 * the test suite, not only by a manual Lighthouse run.
 *
 * The contrast test computes the ratio from the actual CSS token instead of
 * asserting a hex string, so adjusting the shade stays allowed as long as the
 * result is legible.
 */

/**
 * Relative luminance per WCAG 2.1, then the contrast ratio between two colours.
 */
function relativeLuminance(string $hex): float
{
    $value = ltrim($hex, '#');
    $channels = array_map(
        fn (string $pair) => hexdec($pair) / 255,
        str_split($value, 2)
    );

    [$r, $g, $b] = array_map(
        fn (float $channel) => $channel <= 0.03928
            ? $channel / 12.92
            : (($channel + 0.055) / 1.055) ** 2.4,
        $channels
    );

    return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
}

function contrastRatio(string $foreground, string $background): float
{
    $a = relativeLuminance($foreground);
    $b = relativeLuminance($background);

    return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
}

/**
 * Pulls a custom property out of resources/css/app.css.
 */
function cssToken(string $token): string
{
    $css = (string) file_get_contents(resource_path('css/app.css'));

    expect($css)->toMatch('/'.preg_quote($token, '/').'\s*:\s*#[0-9a-fA-F]{6}/');

    preg_match('/'.preg_quote($token, '/').'\s*:\s*(#[0-9a-fA-F]{6})/', $css, $matches);

    return $matches[1];
}

/**
 * Rendered headings in document order, with dialog/template content removed
 * because a closed dialog is not rendered and axe skips it too.
 */
function headingLevels(string $html): array
{
    $html = (string) preg_replace('/<dialog\b.*?<\/dialog>/is', '', $html);
    $html = (string) preg_replace('/<template\b.*?<\/template>/is', '', $html);

    preg_match_all('/<h([1-6])\b/i', $html, $matches);

    return array_map('intval', $matches[1]);
}

test('the gold text token clears the WCAG AA floor on light backgrounds', function () {
    $gold = cssToken('--color-accent-800');

    // slate-50 is the page background, white is the card background.
    expect(contrastRatio($gold, '#f8fafc'))->toBeGreaterThanOrEqual(4.5)
        ->and(contrastRatio($gold, '#ffffff'))->toBeGreaterThanOrEqual(4.5);
});

test('the gold token that failed contrast is no longer used for text', function () {
    // accent-700 measured 3.93:1 on slate-50 and the brand accent 2.12:1; both
    // are below 4.5:1, so neither may carry text on a light background.
    $views = collect(File::allFiles(resource_path('views')))
        ->map(fn (SplFileInfo $file) => $file->getContents())
        ->implode("\n");

    expect($views)->not->toContain('text-accent-700');
});

test('public pages never skip a heading level', function () {
    $service = Service::factory()->published()->create();
    $caseStudy = CaseStudy::factory()->published()->create();
    $post = BlogPost::factory()->published()->create();
    TeamMember::factory()->published()->count(2)->create();

    $urls = [
        route('home'),
        route('services'),
        route('services.show', $service),
        route('blog'),
        route('blog.show', $post),
        route('case-studies'),
        route('case-studies.show', $caseStudy),
        route('team'),
        route('about'),
        route('contact'),
    ];

    foreach ($urls as $url) {
        $levels = headingLevels($this->get($url)->assertOk()->getContent());

        expect($levels)->not->toBeEmpty("No headings rendered on {$url}");

        foreach ($levels as $index => $level) {
            if ($index === 0) {
                // A page may open at h1 or start deeper, but it must not open
                // with a jump past h1 either — axe only flags skips forward.
                continue;
            }

            $previous = $levels[$index - 1];

            expect($level - $previous)->toBeLessThanOrEqual(
                1,
                "Heading skipped from h{$previous} to h{$level} on {$url}"
            );
        }
    }
});

test('the footer sections are h3, not h4', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    // The footer sits after page content whose last heading is an h2, so its
    // section labels are h3; h4 skipped a level on every page.
    expect($html)->not->toMatch('/<h4[^>]*>\s*(Layanan|Perusahaan|Kontak)/');
});
