<?php

use App\Enums\Status;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    $this->admin = User::factory()->create()->assignRole('admin');
});

test('admin can view team members index', function () {
    TeamMember::factory()->count(3)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.team-members.index'))
        ->assertOk()
        ->assertSee('Daftar Anggota Tim');
});

test('admin can view team member create page', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.team-members.create'))
        ->assertOk()
        ->assertSee('Tambah Anggota Tim');
});

test('admin can save a new team member', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.team-members.store'), [
            'name' => 'Budi Santoso',
            'slug' => 'budi-santoso',
            'role' => 'CEO & Founder',
            'bio' => 'Pendiri dan CEO Quananta',
            'linkedin_url' => 'https://linkedin.com/in/budi-santoso',
            'status' => Status::ACTIVE->value,
            'sort_order' => 1,
        ])
        ->assertRedirect(route('admin.team-members.index'));

    $this->assertDatabaseHas('team_members', ['slug' => 'budi-santoso']);
});

test('the team member form preselects the saved status', function () {
    $teamMember = TeamMember::factory()->create([
        'status' => Status::ACTIVE->value,
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.team-members.edit', $teamMember))
        ->assertOk()
        ->assertSee('value="active" selected', false);
});

test('admin can view team member show page', function () {
    $teamMember = TeamMember::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('admin.team-members.show', $teamMember))
        ->assertOk()
        ->assertSee($teamMember->name);
});

test('admin can edit team member', function () {
    $teamMember = TeamMember::factory()->create(['name' => 'Nama Lama']);

    $this->actingAs($this->admin)
        ->put(route('admin.team-members.update', $teamMember), [
            'name' => 'Nama Baru',
            'slug' => 'nama-baru',
            'role' => 'CTO',
            'bio' => 'Bio diperbarui',
            'status' => Status::ACTIVE->value,
            'sort_order' => 5,
        ])
        ->assertRedirect(route('admin.team-members.index'));

    $this->assertDatabaseHas('team_members', [
        'id' => $teamMember->id,
        'name' => 'Nama Baru',
        'slug' => 'nama-baru',
    ]);
});

test('admin can delete team member', function () {
    $teamMember = TeamMember::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.team-members.destroy', $teamMember))
        ->assertRedirect(route('admin.team-members.index'));

    $this->assertDatabaseMissing('team_members', ['id' => $teamMember->id]);
});

test('admin can delete a team member that has a photo', function () {
    Storage::fake('public');

    $teamMember = TeamMember::factory()->create();
    $teamMember->addMedia(UploadedFile::fake()->image('budi.jpg'))
        ->toMediaCollection('photo');

    $mediaId = $teamMember->getFirstMedia('photo')->id;

    $this->actingAs($this->admin)
        ->delete(route('admin.team-members.destroy', $teamMember))
        ->assertRedirect(route('admin.team-members.index'));

    $this->assertDatabaseMissing('team_members', ['id' => $teamMember->id]);
    $this->assertDatabaseMissing('media', ['id' => $mediaId]);
});

test('team member validation requires name', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.team-members.store'), [
            'slug' => 'tanpa-nama',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('name');
});

test('team member slug must be unique', function () {
    TeamMember::factory()->create(['slug' => 'unikal']);

    $this->actingAs($this->admin)
        ->post(route('admin.team-members.store'), [
            'name' => 'Duplikat',
            'slug' => 'unikal',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('slug');
});

test('team member linkedin url must be valid', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.team-members.store'), [
            'name' => 'Test User',
            'linkedin_url' => 'not-a-url',
            'status' => Status::ACTIVE->value,
        ])
        ->assertSessionHasErrors('linkedin_url');
});
