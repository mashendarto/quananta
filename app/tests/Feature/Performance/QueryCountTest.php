<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Query-count guards for the public pages (Task 3.2).
 *
 * These are deliberately structural: they fail when a listing starts lazy
 * loading media per record (the classic N+1) or when a second, near-identical
 * query sneaks back in. Exact numbers may change as pages evolve; the point is
 * that they stay bounded and proportional to the number of model types, not to
 * the number of rows.
 */

/**
 * @return list<string>
 */
function captureQueries(Closure $callback): array
{
    $queries = [];

    DB::listen(function ($query) use (&$queries): void {
        $queries[] = $query->sql;
    });

    $callback();

    return $queries;
}

function seedMediaBearingContent(int $count = 5): void
{
    Storage::fake('public');

    Service::factory()->published()->count(3)->create();

    CaseStudy::factory()->published()->count($count)->create()->each(
        fn (CaseStudy $caseStudy) => $caseStudy
            ->addMedia(UploadedFile::fake()->image("case-{$caseStudy->id}.jpg"))
            ->toMediaCollection('featured_image')
    );

    TeamMember::factory()->published()->count($count)->create()->each(
        fn (TeamMember $member) => $member
            ->addMedia(UploadedFile::fake()->image("member-{$member->id}.jpg"))
            ->toMediaCollection('photo')
    );

    BlogPost::factory()->published()->count($count)->create()->each(
        fn (BlogPost $post) => $post
            ->addMedia(UploadedFile::fake()->image("post-{$post->id}.jpg"))
            ->toMediaCollection('featured_image')
    );
}

test('home page query count stays bounded', function () {
    seedMediaBearingContent();

    $queries = captureQueries(fn () => $this->get(route('home'))->assertOk());

    // services, 3 listings, 3 media batches, footer (shared, no extra query),
    // one read of the contact settings for the JSON-LD, and one read of the
    // editable main-menu row. Cold cache only: the whole payload is cached, so
    // a warm request runs none of these.
    expect(count($queries))->toBeLessThanOrEqual(10);
});

test('home page eager loads media instead of one query per record', function () {
    seedMediaBearingContent(6);

    $queries = captureQueries(fn () => $this->get(route('home'))->assertOk());

    $mediaQueries = array_values(array_filter(
        $queries,
        fn (string $sql) => str_contains($sql, 'from "media"')
    ));

    // One batch per media-bearing model type (case studies, team, blog posts),
    // never one per row: 6 case studies must not produce 6 media queries.
    expect(count($mediaQueries))->toBeLessThanOrEqual(3);
});

test('team listing does not lazy load a photo per member', function () {
    Storage::fake('public');

    TeamMember::factory()->published()->count(6)->create()->each(
        fn (TeamMember $member) => $member
            ->addMedia(UploadedFile::fake()->image("member-{$member->id}.jpg"))
            ->toMediaCollection('photo')
    );

    $queries = captureQueries(fn () => $this->get(route('team'))->assertOk());

    $mediaQueries = array_filter($queries, fn (string $sql) => str_contains($sql, 'from "media"'));

    expect(count($mediaQueries))->toBe(1);
});

test('footer services are not queried twice on the home page', function () {
    seedMediaBearingContent();

    $queries = captureQueries(fn () => $this->get(route('home'))->assertOk());

    $serviceQueries = array_values(array_filter(
        $queries,
        fn (string $sql) => str_contains($sql, 'from "services"')
    ));

    expect(count($serviceQueries))->toBe(1);
});

test('services listing reuses one services query for the page and the footer', function () {
    Service::factory()->published()->count(5)->create();

    $queries = captureQueries(fn () => $this->get(route('services'))->assertOk());

    $serviceQueries = array_filter($queries, fn (string $sql) => str_contains($sql, 'from "services"'));

    expect(count($serviceQueries))->toBe(1);
});

test('footer renders service links on pages that do not load services themselves', function () {
    Service::factory()->published()->create(['title' => 'Layanan Footer Uji']);

    $this->get(route('team'))
        ->assertOk()
        ->assertSee('Layanan Footer Uji');
});
