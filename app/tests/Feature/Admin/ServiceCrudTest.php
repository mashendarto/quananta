<?php

use App\Enums\Status;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('admin can view service show page', function () {
    $service = Service::factory()->create([
        'title' => 'Layanan Detail',
        'full_content' => [
            ['id' => '1', 'type' => 'text', 'data' => ['text' => 'Konten layanan terstruktur.']],
        ],
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.services.show', $service))
        ->assertOk()
        ->assertSee('Layanan Detail')
        ->assertSee('Konten layanan terstruktur.');
});

test('admin services index renders enum status labels', function () {
    Service::factory()->create(['title' => 'Active Service', 'status' => Status::ACTIVE]);
    Service::factory()->create(['title' => 'Draft Service', 'status' => Status::DRAFT]);

    $this->actingAs($this->admin)
        ->get(route('admin.services.index'))
        ->assertOk()
        ->assertSee('Active Service')
        ->assertSee('Aktif')
        ->assertSee('Draf');
});

test('admin can save service content blocks and they render on the public page', function () {
    $service = Service::factory()->create([
        'slug' => 'layanan-uji',
        'title' => 'Layanan Uji',
        'status' => Status::ACTIVE,
    ]);

    $blocks = json_encode([
        ['id' => 'b1', 'type' => 'text', 'data' => ['text' => 'Paragraf pertama layanan.']],
        ['id' => 'b2', 'type' => 'heading', 'data' => ['text' => 'Cakupan', 'level' => '2']],
        ['id' => 'b3', 'type' => 'list', 'data' => ['items' => "Poin satu\nPoin dua", 'style' => 'unordered']],
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.services.update', $service), [
            'title' => 'Layanan Uji',
            'slug' => 'layanan-uji',
            'status' => 'active',
            'content_blocks' => $blocks,
        ])
        ->assertRedirect(route('admin.services.index'));

    expect($service->fresh()->status)->toBe(Status::ACTIVE);

    $this->get(route('services.show', $service))
        ->assertOk()
        ->assertSee('Paragraf pertama layanan.')
        ->assertSee('Cakupan')
        ->assertSee('Poin dua');
});

test('service edit form keeps the active status and shows the block editor', function () {
    $service = Service::factory()->create([
        'status' => Status::ACTIVE,
        'full_content' => [
            ['id' => 'b1', 'type' => 'text', 'data' => ['text' => 'Isi lama.']],
        ],
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.services.edit', $service))
        ->assertOk()
        ->assertSee('data-block-editor', false)
        ->assertSee('name="content_blocks[id]"', false)
        ->assertSee('value="active" selected', false)
        ->assertSee('Isi lama.')
        ->assertDontSee('value="published"', false);
});

test('service preview renders the detail prose variant', function () {
    $response = $this->actingAs($this->admin)
        ->postJson(route('admin.services.preview'), [
            'content_blocks' => json_encode([
                ['id' => 'b1', 'type' => 'text', 'data' => ['text' => 'Pratinjau paragraf.']],
            ]),
        ])
        ->assertOk();

    expect($response->json('html'))
        ->toContain('Pratinjau paragraf.')
        ->not->toContain('max-w-7xl');
});

test('service content rejects block types the detail page cannot render', function () {
    $service = Service::factory()->create(['status' => Status::ACTIVE]);

    $this->actingAs($this->admin)
        ->from(route('admin.services.edit', $service))
        ->put(route('admin.services.update', $service), [
            'title' => $service->title,
            'slug' => $service->slug,
            'status' => 'active',
            'content_blocks' => json_encode([
                ['id' => 'b1', 'type' => 'hero', 'data' => ['heading' => 'Bukan untuk detail']],
            ]),
        ])
        ->assertRedirect(route('admin.services.edit', $service))
        ->assertSessionHasErrors('content_blocks.id');
});

test('service status rejects a value outside the status enum', function () {
    $service = Service::factory()->create(['status' => Status::ACTIVE]);

    $this->actingAs($this->admin)
        ->from(route('admin.services.edit', $service))
        ->put(route('admin.services.update', $service), [
            'title' => $service->title,
            'slug' => $service->slug,
            'status' => 'published',
        ])
        ->assertRedirect(route('admin.services.edit', $service))
        ->assertSessionHasErrors('status');

    expect($service->fresh()->status)->toBe(Status::ACTIVE);
});
