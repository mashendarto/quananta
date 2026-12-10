<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\ContentCache;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Cache behaviour guards (Task 3.2).
 *
 * Two things must hold at once: repeat visits must not hit the database again,
 * and any content edit must be visible on the very next request. The second is
 * the dangerous one — a cache that never invalidates looks perfect in tests and
 * ships stale pages to production.
 *
 * phpunit.xml runs the array cache store, so the cache lives for the lifetime of
 * one test's application instance: a second $this->get() in the same test sees
 * what the first request cached.
 */

/**
 * @return list<string>
 */
function cacheQueries(Closure $callback): array
{
    $queries = [];

    DB::listen(function ($query) use (&$queries): void {
        $queries[] = $query->sql;
    });

    $callback();

    return $queries;
}

/**
 * @param  list<string>  $queries
 * @return list<string>
 */
function contentQueries(array $queries): array
{
    return array_values(array_filter($queries, function (string $sql): bool {
        foreach (['services', 'case_studies', 'blog_posts', 'team_members', 'pages', 'media'] as $table) {
            if (str_contains($sql, "from \"{$table}\"")) {
                return true;
            }
        }

        return false;
    }));
}

test('a repeat home page request is served from cache', function () {
    Service::factory()->published()->count(2)->create();
    TeamMember::factory()->published()->count(2)->create();

    $this->get(route('home'))->assertOk();

    $queries = cacheQueries(fn () => $this->get(route('home'))->assertOk());

    expect(contentQueries($queries))->toBeEmpty();
});

test('a repeat services listing request is served from cache', function () {
    Service::factory()->published()->count(3)->create();

    $this->get(route('services'))->assertOk();

    $queries = cacheQueries(fn () => $this->get(route('services'))->assertOk());

    expect(contentQueries($queries))->toBeEmpty();
});

test('a repeat team page request is served from cache, footer included', function () {
    Service::factory()->published()->create(['title' => 'Layanan Footer Uji']);
    TeamMember::factory()->published()->count(2)->create();

    $this->get(route('team'))->assertOk()->assertSee('Layanan Footer Uji');

    // The footer loads services on this page (no controller pass-through), so a
    // warm hit proves the composer reads the cache rather than the database.
    $queries = cacheQueries(fn () => $this->get(route('team'))
        ->assertOk()
        ->assertSee('Layanan Footer Uji'));

    expect(contentQueries($queries))->toBeEmpty();
});

test('publishing a new service invalidates the cached home page', function () {
    Service::factory()->published()->create(['title' => 'Layanan Lama']);

    $this->get(route('home'))->assertOk()->assertSee('Layanan Lama');

    Service::factory()->published()->create(['title' => 'Layanan Baru']);

    $this->get(route('home'))->assertOk()->assertSee('Layanan Baru');
});

test('updating a service title invalidates the cached listing', function () {
    $service = Service::factory()->published()->create(['title' => 'Judul Awal']);

    $this->get(route('services'))->assertOk()->assertSee('Judul Awal');

    $service->update(['title' => 'Judul Diperbarui']);

    $this->get(route('services'))
        ->assertOk()
        ->assertSee('Judul Diperbarui')
        ->assertDontSee('Judul Awal');
});

test('deleting a post removes it from the cached blog listing', function () {
    $post = BlogPost::factory()->published()->create(['title' => 'Artikel Akan Dihapus']);

    $this->get(route('blog'))->assertOk()->assertSee('Artikel Akan Dihapus');

    $post->delete();

    $this->get(route('blog'))
        ->assertOk()
        ->assertDontSee('Artikel Akan Dihapus');
});

test('publishing a draft makes it appear on the next request', function () {
    $post = BlogPost::factory()->create(['title' => 'Draf Tersembunyi']);

    $this->get(route('blog'))->assertOk()->assertDontSee('Draf Tersembunyi');

    $post->update(['status' => Status::ACTIVE, 'published_at' => now()]);

    $this->get(route('blog'))->assertOk()->assertSee('Draf Tersembunyi');
});

test('attaching media invalidates the cached team page', function () {
    Storage::fake('public');

    $member = TeamMember::factory()->published()->create(['name' => 'Anggota Media']);

    $this->get(route('team'))->assertOk()->assertDontSee('storage');

    $member->addMedia(UploadedFile::fake()->image('member.jpg'))
        ->toMediaCollection('photo');

    $this->get(route('team'))
        ->assertOk()
        ->assertSee('storage', false);
});

test('cache entries are separated per locale', function () {
    BlogPost::factory()->published()->create([
        'title' => 'Artikel Dua Bahasa',
        'category' => ['id' => 'Manajemen Risiko', 'en' => 'Risk Management'],
    ]);

    $this->get(route('blog'))->assertOk()->assertSee('Manajemen Risiko');

    // Same content, other locale: the cached category label must not leak.
    $this->get('/en/blog')
        ->assertOk()
        ->assertSee('Risk Management')
        ->assertDontSee('Manajemen Risiko');
});

test('the version counter advances on every content change', function () {
    $cache = app(ContentCache::class);

    $before = $cache->version();

    Service::factory()->published()->create();

    expect($cache->version())->toBeGreaterThan($before);
});

test('the version key never expires so old fragments cannot resurface', function () {
    $cache = app(ContentCache::class);

    $cache->bump();

    // forever() stores with no expiry; get() would return null for a missing key.
    expect(cache()->get('content:version'))->toBeInt();
});
