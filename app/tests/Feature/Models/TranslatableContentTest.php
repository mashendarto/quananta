<?php

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ============================================================================
// TRANSLATABLE ATTRIBUTES
// ============================================================================

test('page title is translatable', function () {
    $page = Page::factory()->create(['title' => 'Tentang Kami']);

    $page->setTranslation('title', 'en', 'About Us');

    expect($page->getTranslation('title', 'id'))->toBe('Tentang Kami');
    expect($page->getTranslation('title', 'en'))->toBe('About Us');
});

test('missing english translation falls back to indonesian', function () {
    $page = Page::factory()->create(['title' => 'Tentang Kami']);

    app()->setLocale('en');

    expect($page->title)->toBe('Tentang Kami');
});

test('service short description is translatable', function () {
    $service = Service::factory()->create([
        'short_description' => 'Pendampingan keuangan untuk bisnis Anda.',
    ]);

    $service->setTranslation('short_description', 'en', 'Financial advisory for your business.');

    expect($service->getTranslation('short_description', 'id'))
        ->toBe('Pendampingan keuangan untuk bisnis Anda.');
    expect($service->getTranslation('short_description', 'en'))
        ->toBe('Financial advisory for your business.');
});

test('blog post content is translatable', function () {
    $post = BlogPost::factory()->create([
        'content' => 'Konten artikel dalam bahasa Indonesia.',
    ]);

    $post->setTranslation('content', 'en', 'Article content in English.');

    expect($post->getTranslation('content', 'en'))->toBe('Article content in English.');
    expect($post->getTranslation('content', 'id'))->toBe('Konten artikel dalam bahasa Indonesia.');
});

test('case study results are translatable', function () {
    $caseStudy = CaseStudy::factory()->create([
        'results' => [['label' => 'Penghematan biaya', 'value' => '35%']],
    ]);

    $caseStudy->setTranslation('results', 'en', [['label' => 'Cost saving', 'value' => '35%']]);

    expect($caseStudy->getTranslation('results', 'id'))->toBe([['label' => 'Penghematan biaya', 'value' => '35%']]);
    expect($caseStudy->getTranslation('results', 'en'))->toBe([['label' => 'Cost saving', 'value' => '35%']]);
});

test('team member role and bio are translatable', function () {
    $member = TeamMember::factory()->create([
        'role' => 'Konsultan Keuangan Utama',
        'bio' => 'Berpengalaman 15 tahun di sektor keuangan.',
    ]);

    $member->setTranslation('role', 'en', 'Principal Financial Consultant');
    $member->setTranslation('bio', 'en', '15 years of experience in the financial sector.');

    expect($member->getTranslation('role', 'en'))->toBe('Principal Financial Consultant');
    expect($member->getTranslation('bio', 'en'))->toBe('15 years of experience in the financial sector.');
    expect($member->getTranslation('role', 'id'))->toBe('Konsultan Keuangan Utama');
});

test('slug is not translatable and stays identical across locales', function () {
    $page = Page::factory()->create(['title' => 'Tentang Kami']);

    app()->setLocale('en');

    expect($page->slug)->toBe($page->fresh()->slug);
});

test('content blocks are stored per locale', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'profil',
        'title' => 'Profil',
        'content_blocks' => [
            ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Profil Perusahaan']],
        ],
    ]);

    $page->setTranslation('content_blocks', 'en', [
        ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Company Profile']],
    ]);
    $page->save();

    expect($page->getTranslation('content_blocks', 'id')[0]['data']['heading'])->toBe('Profil Perusahaan');
    expect($page->getTranslation('content_blocks', 'en')[0]['data']['heading'])->toBe('Company Profile');
});

// ============================================================================
// RENDERING PER LOCALE
// ============================================================================

test('content blocks render indonesian version by default', function () {
    Page::factory()->published()->create([
        'slug' => 'profil',
        'title' => 'Profil',
        'content_blocks' => [
            ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Profil Perusahaan']],
        ],
    ]);

    $this->get('/profil')->assertOk()->assertSee('Profil Perusahaan');
});

test('content blocks render english version under en prefix', function () {
    $page = Page::factory()->published()->create([
        'slug' => 'profil',
        'title' => 'Profil',
        'content_blocks' => [
            ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Profil Perusahaan']],
        ],
    ]);

    $page->setTranslation('content_blocks', 'en', [
        ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Company Profile']],
    ]);
    $page->save();

    $this->get('/en/profil')->assertOk()->assertSee('Company Profile');
});

test('service title renders per locale on listing page', function () {
    $service = Service::factory()->published()->create(['title' => 'Perencanaan Keuangan']);
    $service->setTranslation('title', 'en', 'Financial Planning')->save();

    $this->get('/services')->assertOk()->assertSee('Perencanaan Keuangan');
    $this->get('/en/services')->assertOk()->assertSee('Financial Planning');
});
