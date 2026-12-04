<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
    Role::findOrCreate('editor', 'web');
});

test('admin middleware allows admin role', function () {
    $admin = User::factory()->create()->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
});

test('admin middleware allows editor role', function () {
    $editor = User::factory()->create()->assignRole('editor');

    $response = $this->actingAs($editor)->get(route('admin.dashboard'));

    $response->assertOk();
});

test('admin middleware blocks user without roles', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.dashboard'));

    $response->assertForbidden();
});

test('admin middleware blocks guest', function () {
    $response = $this->get(route('admin.dashboard'));

    $response->assertRedirect(route('admin.login'));
});

test('admin middleware allows admin to access any admin route', function () {
    $admin = User::factory()->create()->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.pages.index'));

    $response->assertOk();
});

test('admin middleware allows editor to access admin routes', function () {
    $editor = User::factory()->create()->assignRole('editor');

    $response = $this->actingAs($editor)->get(route('admin.pages.index'));

    $response->assertOk();
});
