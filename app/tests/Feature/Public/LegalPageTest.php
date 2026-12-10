<?php

use App\Models\Page;
use App\Models\User;
use App\Support\ContactSettings;
use Database\Seeders\LegalPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::factory()->create();
});

test('the privacy page renders its numbered sections, table of contents and contact band', function () {
    $this->seed(LegalPageSeeder::class);

    $html = $this->get('/privacy')->assertOk()->getContent();

    expect($html)->toContain('Kebijakan Privasi')
        ->and($html)->toContain('Terakhir diperbarui:')
        ->and($html)->toContain('[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]')
        ->and($html)->toContain('data-section="legal-toc"')
        ->and($html)->toContain('Di halaman ini')
        ->and($html)->toContain('data-section="legal-contact"')
        ->and($html)->toContain(ContactSettings::forLocale('id')['email'])
        ->and(substr_count($html, '[ISI OLEH PENASIHAT HUKUM]'))->toBe(8);
});

test('every table of contents link points at a section that exists', function () {
    $this->seed(LegalPageSeeder::class);

    $html = $this->get('/privacy')->assertOk()->getContent();

    preg_match_all('/href="#(bagian-\d+)"/', $html, $links);
    preg_match_all('/id="(bagian-\d+)"/', $html, $anchors);

    expect($links[1])->toHaveCount(8)
        ->and(array_values(array_unique($anchors[1])))->toBe($links[1]);
});

test('the terms page reuses the template without the privacy contact band', function () {
    $this->seed(LegalPageSeeder::class);

    $html = $this->get('/terms')->assertOk()->getContent();

    expect($html)->toContain('Syarat &amp; Ketentuan')
        ->and($html)->toContain('Penggunaan Situs')
        ->and($html)->toContain('data-section="legal-toc"')
        ->and($html)->not->toContain('data-section="legal-contact"')
        ->and(substr_count($html, '[ISI OLEH PENASIHAT HUKUM]'))->toBe(8);
});

test('the date line is formatted for the active locale', function () {
    $this->travelTo('2026-12-10 09:00:00');
    $this->seed(LegalPageSeeder::class);

    $this->get('/privacy')
        ->assertOk()
        ->assertSee('Terakhir diperbarui: 10 Desember 2026');

    $this->get('/en/privacy')
        ->assertOk()
        ->assertSee('Last updated: 10 December 2026')
        ->assertSee('Privacy Policy');
});

test('a page with fewer than three sections gets no table of contents', function () {
    Page::factory()->published()->create([
        'slug' => 'dua-bagian',
        'title' => 'Dua Bagian',
        'content_blocks' => [
            ['id' => 'h1', 'type' => 'heading', 'data' => ['text' => 'Satu', 'level' => '2']],
            ['id' => 'p1', 'type' => 'text', 'data' => ['text' => 'Isi satu.']],
            ['id' => 'h2', 'type' => 'heading', 'data' => ['text' => 'Dua', 'level' => '2']],
            ['id' => 'p2', 'type' => 'text', 'data' => ['text' => 'Isi dua.']],
        ],
    ]);

    $html = $this->get('/dua-bagian')->assertOk()->getContent();

    expect($html)->toContain('id="bagian-01"')
        ->and($html)->toContain('id="bagian-02"')
        ->and($html)->not->toContain('data-section="legal-toc"')
        ->and($html)->not->toContain('Terakhir diperbarui:');
});

test('the legal seeder never overwrites counsel text', function () {
    $this->seed(LegalPageSeeder::class);

    $page = Page::query()->where('slug', 'privacy')->firstOrFail();
    $blocks = $page->content_blocks;
    $blocks['id'][1]['data']['text'] = 'Teks final dari penasihat hukum.';
    $page->content_blocks = $blocks;
    $page->save();

    $this->seed(LegalPageSeeder::class);

    expect(Page::query()->where('slug', 'privacy')->firstOrFail()->content_blocks['id'][1]['data']['text'])
        ->toBe('Teks final dari penasihat hukum.');
});

test('the seeder upgrades the legacy single-placeholder page to the numbered outline', function () {
    $legacy = [
        'id' => [['type' => 'text', 'data' => ['text' => '[ISI OLEH PENASIHAT HUKUM]']]],
        'en' => [['type' => 'text', 'data' => ['text' => '[ISI OLEH PENASIHAT HUKUM]']]],
    ];

    Page::factory()->published()->create([
        'slug' => 'privacy',
        'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
        'content_blocks' => $legacy,
    ]);

    $this->seed(LegalPageSeeder::class);

    $page = Page::query()->where('slug', 'privacy')->firstOrFail();

    expect($page->contentBlocks())->toHaveCount(16)
        ->and($page->excerpt)->not->toBeEmpty()
        ->and($this->get('/privacy')->assertOk()->getContent())->toContain('id="bagian-08"');
});
