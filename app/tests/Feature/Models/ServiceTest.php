<?php

use App\Enums\Status;
use App\Models\Service;

test('service factory creates a draft service by default', function () {
    $service = Service::factory()->create();

    expect($service->status)->toBe(Status::DRAFT);
});

test('service factory defaults sort order to zero', function () {
    $service = Service::factory()->create();

    expect($service->sort_order)->toBe(0);
});

test('service generates a slug from the title', function () {
    $service = Service::factory()->create(['title' => 'Perencanaan Keuangan']);

    expect($service->slug)->toBe('perencanaan-keuangan');
});

test('service slug is unique when titles are identical', function () {
    Service::factory()->create(['title' => 'Perencanaan Keuangan']);
    $second = Service::factory()->create(['title' => 'Perencanaan Keuangan']);

    expect($second->slug)->toBe('perencanaan-keuangan-1');
});

test('service keeps an explicitly provided slug', function () {
    $service = Service::factory()->create([
        'slug' => 'layanan-kustom',
        'title' => 'Judul Apa Pun',
    ]);

    expect($service->slug)->toBe('layanan-kustom');
});

test('service published scope returns only active services', function () {
    $published = Service::factory()->published()->create();
    Service::factory()->draft()->create();
    Service::factory()->archived()->create();

    $services = Service::published()->get();

    expect($services)->toHaveCount(1)
        ->and($services->first()->is($published))->toBeTrue();
});

test('service draft scope returns only draft services', function () {
    $draft = Service::factory()->draft()->create();
    Service::factory()->published()->create();
    Service::factory()->archived()->create();

    $services = Service::draft()->get();

    expect($services)->toHaveCount(1)
        ->and($services->first()->is($draft))->toBeTrue();
});

test('service ordered scope sorts by sort order ascending', function () {
    $third = Service::factory()->create(['sort_order' => 3]);
    $first = Service::factory()->create(['sort_order' => 1]);
    $second = Service::factory()->create(['sort_order' => 2]);

    expect(Service::ordered()->pluck('id')->all())->toBe([
        $first->id,
        $second->id,
        $third->id,
    ]);
});

test('service casts full_content to an array', function () {
    $service = Service::factory()->create([
        'full_content' => [
            ['type' => 'paragraph', 'data' => ['text' => 'Kami membantu klien.']],
        ],
    ]);

    expect($service->full_content)->toBeArray()
        ->and($service->full_content[0]['type'])->toBe('paragraph');
});

test('service url uses the layanan prefix', function () {
    $service = Service::factory()->create(['slug' => 'perencanaan-keuangan']);

    expect($service->url)->toBe('/layanan/perencanaan-keuangan');
});

test('service seo title falls back to the title', function () {
    $service = Service::factory()->create([
        'title' => 'Perencanaan Keuangan',
        'meta_title' => null,
    ]);

    expect($service->seo_title)->toBe('Perencanaan Keuangan');
});

test('service seo title prefers the meta title', function () {
    $service = Service::factory()->create([
        'title' => 'Perencanaan Keuangan',
        'meta_title' => 'Judul Meta SEO',
    ]);

    expect($service->seo_title)->toBe('Judul Meta SEO');
});

test('service seo description falls back to the short description', function () {
    $service = Service::factory()->create([
        'short_description' => 'Konsultasi perencanaan keuangan pribadi.',
        'meta_description' => null,
    ]);

    expect($service->seo_description)->toBe('Konsultasi perencanaan keuangan pribadi.');
});

test('service seo description prefers the meta description', function () {
    $service = Service::factory()->create([
        'short_description' => 'Konsultasi perencanaan keuangan pribadi.',
        'meta_description' => 'Deskripsi meta SEO.',
    ]);

    expect($service->seo_description)->toBe('Deskripsi meta SEO.');
});

test('service icon is nullable', function () {
    $service = Service::factory()->create(['icon' => null]);

    expect($service->icon)->toBeNull();
});
