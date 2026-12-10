<?php

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('every content form shows a tab per language', function (string $route, array $fields) {
    $response = $this->actingAs($this->admin)->get(route($route));

    $response->assertOk()
        ->assertSee('role="tablist"', false)
        ->assertSee('role="tabpanel"', false);

    foreach ($fields as $field) {
        $response->assertSee($field, false);
    }
})->with([
    ['admin.services.create', ['name="title[id]"', 'name="title[en]"', 'name="content_blocks[en]"']],
    ['admin.case-studies.create', ['name="title[id]"', 'name="title[en]"', 'name="results[en]"']],
    ['admin.team-members.create', ['name="role[id]"', 'name="role[en]"', 'name="bio[en]"']],
    ['admin.blog-posts.create', ['name="title[id]"', 'name="title[en]"', 'name="content[en]"']],
]);

test('a service saves its content per language and /en serves english', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.services.store'), [
            'title' => ['id' => 'Pembiayaan Proyek', 'en' => 'Project Financing'],
            'short_description' => ['id' => 'Ringkasan Indonesia.', 'en' => 'English summary.'],
            'slug' => 'pembiayaan-proyek',
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Isi Indonesia.']]]),
                'en' => json_encode([['type' => 'text', 'data' => ['text' => 'English body.']]]),
            ],
        ])
        ->assertRedirect(route('admin.services.index'));

    $service = Service::query()->where('slug', 'pembiayaan-proyek')->firstOrFail();

    expect($service->getTranslation('title', 'id'))->toBe('Pembiayaan Proyek')
        ->and($service->getTranslation('title', 'en'))->toBe('Project Financing')
        ->and($service->contentBlocksFor('en')[0]['data']['text'])->toBe('English body.');

    $this->get('/service/pembiayaan-proyek')->assertOk()->assertSee('Isi Indonesia.');
    $this->get('/en/service/pembiayaan-proyek')->assertOk()->assertSee('English body.');
});

test('an empty english service tab falls back to indonesian', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.services.store'), [
            'title' => ['id' => 'Layanan Satu Bahasa', 'en' => ''],
            'short_description' => ['id' => 'Ringkasan Indonesia.', 'en' => ''],
            'slug' => 'layanan-satu-bahasa',
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Isi Indonesia.']]]),
                'en' => '[]',
            ],
        ])
        ->assertRedirect(route('admin.services.index'));

    $service = Service::query()->where('slug', 'layanan-satu-bahasa')->firstOrFail();

    expect($service->getTranslations('title'))->not->toHaveKey('en')
        ->and($service->contentBlocksFor('en'))->toBeEmpty();

    $this->get('/en/service/layanan-satu-bahasa')
        ->assertOk()
        ->assertSee('Layanan Satu Bahasa')
        ->assertSee('Isi Indonesia.');
});

test('updating the indonesian tab keeps the english translation', function () {
    $service = Service::factory()->create([
        'title' => ['id' => 'Judul Awal', 'en' => 'Initial Title'],
        'slug' => 'judul-awal',
        'status' => Status::ACTIVE,
        'published_at' => now(),
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.services.update', $service), [
            'title' => ['id' => 'Judul Diperbarui'],
            'slug' => 'judul-awal',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.services.index'));

    $service->refresh();

    expect($service->getTranslation('title', 'id'))->toBe('Judul Diperbarui')
        ->and($service->getTranslation('title', 'en'))->toBe('Initial Title');
});

test('a malformed english block reports against the english tab only', function () {
    $this->actingAs($this->admin)
        ->from(route('admin.services.create'))
        ->post(route('admin.services.store'), [
            'title' => ['id' => 'Layanan Rusak', 'en' => 'Broken Service'],
            'slug' => 'layanan-rusak',
            'status' => Status::ACTIVE->value,
            'content_blocks' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Aman']]]),
                'en' => json_encode([['type' => 'hero', 'data' => ['heading' => 'Tidak untuk detail']]]),
            ],
        ])
        ->assertSessionHasErrors('content_blocks.en')
        ->assertSessionDoesntHaveErrors('content_blocks.id');

    expect(Service::query()->where('slug', 'layanan-rusak')->exists())->toBeFalse();
});

test('a case study saves title, story, and results per language', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.case-studies.store'), [
            'title' => ['id' => 'Studi Dua Bahasa', 'en' => 'Bilingual Case Study'],
            'slug' => 'studi-dua-bahasa',
            'description' => ['id' => 'Deskripsi Indonesia.', 'en' => 'English description.'],
            'summary' => ['id' => 'Ringkasan Indonesia.', 'en' => 'English summary.'],
            'body' => ['id' => 'Paragraf satu.', 'en' => 'First paragraph.'],
            'results' => [
                'id' => '{"Penghematan biaya modal": "22%"}',
                'en' => '{"Cost of capital saving": "22%"}',
            ],
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect(route('admin.case-studies.index'));

    $caseStudy = CaseStudy::query()->where('slug', 'studi-dua-bahasa')->firstOrFail();

    expect($caseStudy->getTranslation('title', 'en'))->toBe('Bilingual Case Study')
        ->and($caseStudy->getTranslation('body', 'en'))->toBe('First paragraph.')
        ->and($caseStudy->getTranslation('results', 'en'))->toBe(['Cost of capital saving' => '22%']);

    $this->get('/en/case-studies/studi-dua-bahasa')
        ->assertOk()
        ->assertSee('Bilingual Case Study')
        ->assertSee('First paragraph.')
        ->assertSee('Cost of capital saving');
});

test('a team member saves role and bio per language', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.team-members.store'), [
            'name' => 'Budi Santoso',
            'slug' => 'budi-santoso',
            'role' => ['id' => 'Direktur Utama', 'en' => 'Managing Director'],
            'bio' => ['id' => 'Bio Indonesia.', 'en' => 'English bio.'],
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect(route('admin.team-members.index'));

    $member = TeamMember::query()->where('slug', 'budi-santoso')->firstOrFail();

    expect($member->getTranslation('role', 'en'))->toBe('Managing Director')
        ->and($member->getTranslation('bio', 'id'))->toBe('Bio Indonesia.');

    $this->get('/en/team')
        ->assertOk()
        ->assertSee('Managing Director')
        ->assertSee('English bio.');
});

test('a blog post saves its body and category per language', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.blog-posts.store'), [
            'title' => ['id' => 'Artikel Dua Bahasa', 'en' => 'Bilingual Article'],
            'slug' => 'artikel-dua-bahasa',
            'excerpt' => ['id' => 'Ringkasan Indonesia.', 'en' => 'English excerpt.'],
            'category' => ['id' => 'Strategi', 'en' => 'Strategy'],
            'content' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Isi Indonesia.']]]),
                'en' => json_encode([['type' => 'text', 'data' => ['text' => 'English body.']]]),
            ],
            'status' => Status::ACTIVE->value,
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect(route('admin.blog-posts.index'));

    $post = BlogPost::query()->where('slug', 'artikel-dua-bahasa')->firstOrFail();

    expect($post->getTranslation('title', 'en'))->toBe('Bilingual Article')
        ->and($post->getTranslation('category', 'en'))->toBe('Strategy')
        ->and($post->contentBlocksFor('en')[0]['data']['text'])->toBe('English body.');

    $this->get('/en/blog/artikel-dua-bahasa')
        ->assertOk()
        ->assertSee('Bilingual Article')
        ->assertSee('English body.');
});

test('a malformed english blog body reports against the english tab only', function () {
    $this->actingAs($this->admin)
        ->from(route('admin.blog-posts.create'))
        ->post(route('admin.blog-posts.store'), [
            'title' => ['id' => 'Artikel Rusak', 'en' => 'Broken Article'],
            'slug' => 'artikel-rusak',
            'status' => Status::ACTIVE->value,
            'content' => [
                'id' => json_encode([['type' => 'text', 'data' => ['text' => 'Aman']]]),
                'en' => json_encode([['type' => 'hero', 'data' => ['heading' => 'Tidak untuk detail']]]),
            ],
        ])
        ->assertSessionHasErrors('content.en')
        ->assertSessionDoesntHaveErrors('content.id');

    expect(BlogPost::query()->where('slug', 'artikel-rusak')->exists())->toBeFalse();
});
