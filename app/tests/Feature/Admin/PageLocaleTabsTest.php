<?php

use App\Enums\Status;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('the page form shows one tab per language', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.pages.create'));

    $response->assertOk()
        ->assertSee('role="tablist"', false)
        ->assertSee('role="tabpanel"', false)
        ->assertSee('name="title[id]"', false)
        ->assertSee('name="title[en]"', false)
        ->assertSee('name="content_blocks[id]"', false)
        ->assertSee('name="content_blocks[en]"', false)
        ->assertSee('memakai versi Indonesia');
});

test('admin can save different content for each language', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
            'slug' => 'kebijakan-privasi',
            'excerpt' => ['id' => 'Ringkasan Indonesia.', 'en' => 'English summary.'],
            'meta_title' => ['id' => 'Privasi', 'en' => 'Privacy'],
            'meta_description' => ['id' => 'Meta Indonesia.', 'en' => 'English meta.'],
            'status' => Status::ACTIVE->value,
            'content_blocks' => [
                'id' => json_encode([['type' => 'heading', 'data' => ['text' => 'Ruang Lingkup', 'level' => '2']]]),
                'en' => json_encode([['type' => 'heading', 'data' => ['text' => 'Scope', 'level' => '2']]]),
            ],
        ])
        ->assertRedirect(route('admin.pages.index'));

    $page = Page::query()->where('slug', 'kebijakan-privasi')->firstOrFail();

    expect($page->getTranslation('title', 'id'))->toBe('Kebijakan Privasi')
        ->and($page->getTranslation('title', 'en'))->toBe('Privacy Policy')
        ->and($page->getTranslation('excerpt', 'en'))->toBe('English summary.')
        ->and($page->getTranslation('meta_description', 'id'))->toBe('Meta Indonesia.')
        ->and($page->contentBlocksFor('id')[0]['data']['text'])->toBe('Ruang Lingkup')
        ->and($page->contentBlocksFor('en')[0]['data']['text'])->toBe('Scope');
});

test('an empty english tab falls back to indonesian instead of publishing blank content', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Satu Bahasa', 'en' => ''],
            'slug' => 'satu-bahasa',
            'excerpt' => ['id' => 'Ringkasan Indonesia.', 'en' => ''],
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Isi Indonesia.']]]),
                'en' => '[]',
            ],
        ])
        ->assertRedirect(route('admin.pages.index'));

    $page = Page::query()->where('slug', 'satu-bahasa')->firstOrFail();

    expect($page->contentBlocksFor('en'))->toBeEmpty()
        ->and($page->getTranslations('content_blocks'))->toHaveKey('id')
        ->and($page->getTranslations('content_blocks'))->not->toHaveKey('en');

    $this->get('/en/satu-bahasa')
        ->assertOk()
        ->assertSee('Halaman Satu Bahasa')
        ->assertSee('Isi Indonesia.');
});

test('the indonesian title is required while the english title is optional', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => '', 'en' => 'Only English'],
            'slug' => 'tanpa-judul',
        ])
        ->assertSessionHasErrors('title.id');

    expect(Page::query()->where('slug', 'tanpa-judul')->exists())->toBeFalse();
});

test('a malformed block in the english tab reports against that tab only', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Rusak', 'en' => 'Broken Page'],
            'slug' => 'halaman-rusak-en',
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Aman']]]),
                'en' => '{not-json',
            ],
        ])
        ->assertSessionHasErrors('content_blocks.en');

    expect(Page::query()->where('slug', 'halaman-rusak-en')->exists())->toBeFalse();
});

test('unknown locales are rejected instead of silently stored', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Judul', 'fr' => 'Titre'],
            'slug' => 'bahasa-aneh',
        ])
        ->assertSessionHasErrors('title');
});

test('the edit form pre-fills both language tabs', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'dua-bahasa',
        'title' => ['id' => 'Judul Indonesia', 'en' => 'English Title'],
        'excerpt' => ['id' => 'Ringkasan ID', 'en' => 'English summary'],
        'content_blocks' => [
            'id' => [['id' => 'id-blok', 'type' => 'text', 'data' => ['text' => 'Isi ID']]],
            'en' => [['id' => 'en-blok', 'type' => 'text', 'data' => ['text' => 'English body']]],
        ],
    ]);

    $response = $this->actingAs($this->admin)->get(route('admin.pages.edit', $page));

    $response->assertOk()
        ->assertSee('Judul Indonesia')
        ->assertSee('English Title')
        ->assertSee('id-blok')
        ->assertSee('en-blok')
        ->assertSee('English body');
});

test('updating one locale keeps the other locale intact', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'tetap-dua-bahasa',
        'title' => ['id' => 'Lama ID', 'en' => 'Old EN'],
        'content_blocks' => [
            'id' => [['id' => 'id-blok', 'type' => 'text', 'data' => ['text' => 'Isi ID']]],
            'en' => [['id' => 'en-blok', 'type' => 'text', 'data' => ['text' => 'English body']]],
        ],
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.pages.update', $page), [
            'title' => ['id' => 'Baru ID', 'en' => 'Old EN'],
            'slug' => 'tetap-dua-bahasa',
            'status' => $page->status->value,
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Isi ID baru']]]),
                'en' => json_encode([['type' => 'text', 'data' => ['text' => 'English body']]]),
            ],
        ])
        ->assertRedirect(route('admin.pages.index'));

    $page->refresh();

    expect($page->getTranslation('title', 'id'))->toBe('Baru ID')
        ->and($page->getTranslation('title', 'en'))->toBe('Old EN')
        ->and($page->contentBlocksFor('id')[0]['data']['text'])->toBe('Isi ID baru')
        ->and($page->contentBlocksFor('en')[0]['data']['text'])->toBe('English body');
});
