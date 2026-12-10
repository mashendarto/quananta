<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use App\Support\AboutSettings;
use Database\Seeders\BlogPostContentSeeder;
use Database\Seeders\CaseStudyContentSeeder;
use Database\Seeders\PageContentSeeder;
use Database\Seeders\ServiceContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    User::factory()->create();

    $this->seed([
        ServiceContentSeeder::class,
        CaseStudyContentSeeder::class,
        BlogPostContentSeeder::class,
        PageContentSeeder::class,
    ]);
});

test('every seeded service has bilingual titles, copy, and SEO fields', function () {
    expect(Service::count())->toBe(6);

    foreach (Service::all() as $service) {
        foreach (['id', 'en'] as $locale) {
            expect($service->getTranslation('title', $locale))->not->toBeEmpty()
                ->and($service->getTranslation('short_description', $locale))->not->toBeEmpty()
                ->and($service->getTranslation('meta_title', $locale))->not->toBeEmpty()
                ->and($service->getTranslation('meta_description', $locale))->not->toBeEmpty();
        }

        expect(mb_strlen($service->getTranslation('meta_title', 'id')))->toBeLessThanOrEqual(70);
        expect(mb_strlen($service->getTranslation('meta_description', 'id')))->toBeBetween(50, 180);
    }
});

test('every seeded case study has bilingual copy, SEO fields, and a client name', function () {
    expect(CaseStudy::count())->toBe(3);

    foreach (CaseStudy::all() as $caseStudy) {
        foreach (['id', 'en'] as $locale) {
            expect($caseStudy->getTranslation('title', $locale))->not->toBeEmpty()
                ->and($caseStudy->getTranslation('description', $locale))->not->toBeEmpty()
                ->and($caseStudy->getTranslation('meta_title', $locale))->not->toBeEmpty()
                ->and($caseStudy->getTranslation('meta_description', $locale))->not->toBeEmpty();
        }

        expect($caseStudy->client_name)->not->toBeEmpty();
    }
});

test('every seeded blog post has bilingual copy and SEO fields', function () {
    expect(BlogPost::count())->toBe(4);

    foreach (BlogPost::all() as $post) {
        foreach (['id', 'en'] as $locale) {
            expect($post->getTranslation('title', $locale))->not->toBeEmpty()
                ->and($post->getTranslation('excerpt', $locale))->not->toBeEmpty()
                ->and($post->getTranslation('meta_title', $locale))->not->toBeEmpty()
                ->and($post->getTranslation('meta_description', $locale))->not->toBeEmpty();
        }
    }
});

test('the about page is seeded as active, bilingual, and editable', function () {
    $page = Page::query()->where('slug', 'about')->first();

    expect($page)->not->toBeNull()
        ->and($page->status)->toBe(Status::ACTIVE)
        ->and($page->getTranslation('title', 'id'))->toBe('Tentang Quananta')
        ->and($page->getTranslation('title', 'en'))->toBe('About Quananta');

    foreach (['id', 'en'] as $locale) {
        expect($page->getTranslation('meta_title', $locale))->not->toBeEmpty()
            ->and($page->getTranslation('meta_description', $locale))->not->toBeEmpty();
    }

    // The story is edited from the Tentang screen, with lang/site.php as the
    // fallback, so the seeded page needs no blocks to render the approved copy.
    expect(AboutSettings::forLocale('id')['story'])->toHaveCount(3)
        ->and(AboutSettings::forLocale('en')['story'])->toHaveCount(3);
});

test('re-running the about seeder keeps admin edits', function () {
    $page = Page::query()->where('slug', 'about')->firstOrFail();
    $page->setTranslation('title', 'id', 'Tentang Kami');
    $page->save();

    $this->seed(PageContentSeeder::class);

    expect(Page::query()->where('slug', 'about')->firstOrFail()->getTranslation('title', 'id'))
        ->toBe('Tentang Kami');
});
