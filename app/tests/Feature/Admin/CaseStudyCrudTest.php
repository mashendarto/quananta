<?php

use App\Enums\Status;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
    $this->service1 = Service::factory()->create(['title' => 'Project Financing']);
    $this->service2 = Service::factory()->create(['title' => 'Bank Instruments']);
});

test('admin can view case studies index', function () {
    CaseStudy::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.case-studies.index'))
        ->assertOk()
        ->assertSee('Daftar Studi Kasus');
});

test('admin can view case study create page', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.case-studies.create'))
        ->assertOk()
        ->assertSee('Tambah Studi Kasus');
});

test('admin can save a new case study', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Proyek Pembiayaan Infrastruktur',
            'slug' => 'proyek-pembiayaan-infrastruktur',
            'description' => 'Studi kasus lengkap tentang pembiayaan infrastruktur tol.',
            'results' => ['Penghematan biaya modal' => '22%', 'Waktu financial close' => '5 bulan'],
            'client_name' => 'PT Infrastruktur Nusantara',
            'project_duration' => '6 bulan',
            'project_value' => 'Rp 500 Miliar',
            'status' => Status::ACTIVE->value,
            'services' => [$this->service1->id, $this->service2->id],
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $this->assertDatabaseHas('case_studies', ['slug' => 'proyek-pembiayaan-infrastruktur']);
    $caseStudy = CaseStudy::where('slug', 'proyek-pembiayaan-infrastruktur')->first();
    $this->assertCount(2, $caseStudy->services);
    expect($caseStudy->results)->toMatchArray([
        'Penghematan biaya modal' => '22%',
        'Waktu financial close' => '5 bulan',
    ]);
});

test('admin can save results as a label/value JSON object', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Proyek dengan Hasil',
            'slug' => 'proyek-dengan-hasil',
            'description' => 'Deskripsi singkat.',
            'summary' => 'Ringkasan hero.',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'results' => '{"Penghematan biaya modal": "22%", "Rasio utang terhadap ekuitas": "2,4×"}',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $caseStudy = CaseStudy::where('slug', 'proyek-dengan-hasil')->firstOrFail();

    expect($caseStudy->results)->toBe([
        'Penghematan biaya modal' => '22%',
        'Rasio utang terhadap ekuitas' => '2,4×',
    ])->and($caseStudy->bodyParagraphs())->toBe(['Paragraf pertama.', 'Paragraf kedua.']);
});

test('admin can view case study show page', function () {
    $caseStudy = CaseStudy::factory()->create();
    $caseStudy->services()->attach($this->service1);

    $this->actingAs($this->admin)
        ->get(route('admin.case-studies.show', $caseStudy))
        ->assertOk()
        ->assertSee($caseStudy->title);
});

test('admin can edit case study', function () {
    $caseStudy = CaseStudy::factory()->create(['title' => 'Judul Lama']);
    $caseStudy->services()->attach($this->service1);

    $this->actingAs($this->admin)
        ->put(route('admin.case-studies.update', $caseStudy), [
            'title' => 'Judul Baru',
            'slug' => 'judul-baru',
            'description' => 'Deskripsi diperbarui',
            'results' => ['Rasio utang terhadap ekuitas' => '2,4×'],
            'client_name' => 'Klien Baru',
            'project_duration' => '3 bulan',
            'project_value' => 'Rp 100 Miliar',
            'status' => Status::ACTIVE->value,
            'services' => [$this->service2->id],
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $this->assertDatabaseHas('case_studies', [
        'id' => $caseStudy->id,
        'title' => json_encode(['id' => 'Judul Baru']),
        'slug' => 'judul-baru',
    ]);

    $caseStudy->refresh();
    $this->assertCount(1, $caseStudy->services);
    $this->assertEquals($this->service2->id, $caseStudy->services->first()->id);
});

test('admin can delete case study', function () {
    $caseStudy = CaseStudy::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.case-studies.destroy', $caseStudy))
        ->assertRedirect(route('admin.case-studies.index'));

    $this->assertDatabaseMissing('case_studies', ['id' => $caseStudy->id]);
});

test('admin can delete a case study that has featured and gallery media', function () {
    Storage::fake('public');

    $caseStudy = CaseStudy::factory()->create();
    $caseStudy->addMedia(UploadedFile::fake()->image('utama.jpg'))
        ->toMediaCollection('featured_image');
    $caseStudy->addMedia(UploadedFile::fake()->image('galeri-1.jpg'))
        ->toMediaCollection('gallery');
    $caseStudy->addMedia(UploadedFile::fake()->image('galeri-2.jpg'))
        ->toMediaCollection('gallery');

    $mediaIds = $caseStudy->media()->pluck('id')->all();

    $this->actingAs($this->admin)
        ->delete(route('admin.case-studies.destroy', $caseStudy))
        ->assertRedirect(route('admin.case-studies.index'));

    $this->assertDatabaseMissing('case_studies', ['id' => $caseStudy->id]);

    foreach ($mediaIds as $mediaId) {
        $this->assertDatabaseMissing('media', ['id' => $mediaId]);
    }
});

test('case study validation requires title', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'slug' => 'tanpa-judul',
            'description' => 'Ada deskripsi',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('title');
});

test('case study validation requires description', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Ada Judul',
            'slug' => 'ada-judul',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('description');
});

test('case study slug must be unique', function () {
    CaseStudy::factory()->create(['slug' => 'unikal']);

    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Duplikat',
            'slug' => 'unikal',
            'description' => 'Deskripsi',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('slug');
});

test('case study results must be a label/value object', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Test',
            'slug' => 'test-results',
            'description' => 'Deskripsi',
            'results' => '["Hasil tanpa label"]',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('results');
});

test('case study services must exist', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => 'Test',
            'slug' => 'test-services',
            'description' => 'Deskripsi',
            'status' => Status::ACTIVE->value,
            'services' => [99999],
        ])
        ->assertSessionHasErrors('services.*');
});
