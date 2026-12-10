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

test('admin can view pages index', function () {
    Page::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.pages.index'))
        ->assertOk()
        ->assertSee('Daftar Halaman');
});

test('admin can save a new page', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Baru'],
            'slug' => 'halaman-baru',
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.pages.index'));

    $this->assertDatabaseHas('pages', ['slug' => 'halaman-baru']);
});

test('admin can delete a page', function () {
    $page = Page::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.pages.destroy', $page))
        ->assertRedirect(route('admin.pages.index'));

    $this->assertDatabaseMissing('pages', ['id' => $page->id]);
});

test('admin can view page show page', function () {
    $page = Page::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.pages.show', $page))
        ->assertOk();
});

test('admin can save and update the page summary', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.pages.store'), [
            'title' => ['id' => 'Halaman Ringkas'],
            'slug' => 'halaman-ringkas',
            'excerpt' => ['id' => 'Ringkasan singkat halaman.'],
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.pages.index'));

    $page = Page::query()->where('slug', 'halaman-ringkas')->firstOrFail();
    expect($page->excerpt)->toBe('Ringkasan singkat halaman.');

    $this->actingAs($this->admin)
        ->put(route('admin.pages.update', $page), [
            'title' => ['id' => 'Halaman Ringkas'],
            'slug' => 'halaman-ringkas',
            'excerpt' => ['id' => 'Ringkasan yang diperbarui.'],
            'status' => Status::ACTIVE->value,
        ])
        ->assertRedirect(route('admin.pages.index'));

    expect($page->fresh()->excerpt)->toBe('Ringkasan yang diperbarui.');
});

test('the page form exposes the summary field', function () {
    $page = Page::factory()->create(['excerpt' => 'Ringkasan lama.']);

    $this->actingAs($this->admin)
        ->get(route('admin.pages.edit', $page))
        ->assertOk()
        ->assertSee('name="excerpt[id]"', false)
        ->assertSee('Ringkasan lama.');
});
