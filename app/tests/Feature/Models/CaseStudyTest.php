<?php

use App\Enums\Status;
use App\Models\CaseStudy;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('case study factory creates a draft case study by default', function () {
    $caseStudy = CaseStudy::factory()->create();

    expect($caseStudy->status)->toBe(Status::DRAFT);
});

test('case study generates a slug from the title', function () {
    $caseStudy = CaseStudy::factory()->create([
        'title' => 'Pendanaan Proyek Infrastruktur',
    ]);

    expect($caseStudy->slug)->toBe('pendanaan-proyek-infrastruktur');
});

test('case study slug is unique when titles are identical', function () {
    CaseStudy::factory()->create(['title' => 'Pendanaan Proyek Infrastruktur']);
    $second = CaseStudy::factory()->create(['title' => 'Pendanaan Proyek Infrastruktur']);

    expect($second->slug)->toBe('pendanaan-proyek-infrastruktur-1');
});

test('case study keeps an explicitly provided slug', function () {
    $caseStudy = CaseStudy::factory()->create([
        'slug' => 'studi-kasus-kustom',
        'title' => 'Judul Apa Pun',
    ]);

    expect($caseStudy->slug)->toBe('studi-kasus-kustom');
});

test('case study persists client name and description', function () {
    $caseStudy = CaseStudy::factory()->create([
        'client_name' => 'PT Maju Bersama',
        'description' => 'Struktur pendanaan proyek energi terbarukan.',
    ]);

    expect($caseStudy->client_name)->toBe('PT Maju Bersama')
        ->and($caseStudy->description)->toBe('Struktur pendanaan proyek energi terbarukan.');
});

test('case study published scope returns only active case studies', function () {
    $published = CaseStudy::factory()->published()->create();
    CaseStudy::factory()->draft()->create();
    CaseStudy::factory()->archived()->create();

    $caseStudies = CaseStudy::published()->get();

    expect($caseStudies)->toHaveCount(1)
        ->and($caseStudies->first()->is($published))->toBeTrue();
});

test('case study draft scope returns only draft case studies', function () {
    $draft = CaseStudy::factory()->draft()->create();
    CaseStudy::factory()->published()->create();
    CaseStudy::factory()->archived()->create();

    $caseStudies = CaseStudy::draft()->get();

    expect($caseStudies)->toHaveCount(1)
        ->and($caseStudies->first()->is($draft))->toBeTrue();
});

test('case study casts results to an array', function () {
    $caseStudy = CaseStudy::factory()->create([
        'results' => [
            'nilai_proyek' => 'Rp 250 miliar',
            'durasi' => '18 bulan',
        ],
    ]);

    expect($caseStudy->results)->toBeArray()
        ->and($caseStudy->results['nilai_proyek'])->toBe('Rp 250 miliar');
});

test('case study url uses the studi-kasus prefix', function () {
    $caseStudy = CaseStudy::factory()->create([
        'slug' => 'pendanaan-proyek-infrastruktur',
    ]);

    expect($caseStudy->url)->toBe('/studi-kasus/pendanaan-proyek-infrastruktur');
});

test('case study seo title falls back to the title', function () {
    $caseStudy = CaseStudy::factory()->create([
        'title' => 'Pendanaan Proyek Infrastruktur',
        'meta_title' => null,
    ]);

    expect($caseStudy->seo_title)->toBe('Pendanaan Proyek Infrastruktur');
});

test('case study seo title prefers the meta title', function () {
    $caseStudy = CaseStudy::factory()->create([
        'title' => 'Pendanaan Proyek Infrastruktur',
        'meta_title' => 'Judul Meta SEO',
    ]);

    expect($caseStudy->seo_title)->toBe('Judul Meta SEO');
});

test('case study seo description falls back to the description', function () {
    $caseStudy = CaseStudy::factory()->create([
        'description' => 'Struktur pendanaan proyek energi terbarukan.',
        'meta_description' => null,
    ]);

    expect($caseStudy->seo_description)->toBe('Struktur pendanaan proyek energi terbarukan.');
});

test('case study seo description prefers the meta description', function () {
    $caseStudy = CaseStudy::factory()->create([
        'description' => 'Struktur pendanaan proyek energi terbarukan.',
        'meta_description' => 'Deskripsi meta SEO.',
    ]);

    expect($caseStudy->seo_description)->toBe('Deskripsi meta SEO.');
});

test('case study can have many services attached', function () {
    $caseStudy = CaseStudy::factory()->create();
    $planning = Service::factory()->create();
    $financing = Service::factory()->create();

    $caseStudy->services()->sync([$planning->id, $financing->id]);

    expect($caseStudy->services()->pluck('services.id')->all())
        ->toBe([$planning->id, $financing->id]);
});

test('service can have many case studies attached', function () {
    $service = Service::factory()->create();
    $first = CaseStudy::factory()->create();
    $second = CaseStudy::factory()->create();

    $service->caseStudies()->sync([$first->id, $second->id]);

    expect($service->caseStudies()->pluck('case_studies.id')->all())
        ->toBe([$first->id, $second->id]);
});

test('case study stores featured image and gallery media', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->create();

    $caseStudy->addMedia(UploadedFile::fake()->image('utama.jpg'))
        ->toMediaCollection('featured_image');
    $caseStudy->addMedia(UploadedFile::fake()->image('galeri-1.jpg'))
        ->toMediaCollection('gallery');
    $caseStudy->addMedia(UploadedFile::fake()->image('galeri-2.jpg'))
        ->toMediaCollection('gallery');

    expect($caseStudy->getFirstMediaUrl('featured_image'))->not->toBeEmpty()
        ->and($caseStudy->getMedia('gallery'))->toHaveCount(2);
});
