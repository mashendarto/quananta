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
