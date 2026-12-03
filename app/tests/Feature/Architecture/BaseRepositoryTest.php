<?php

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->repository = new UserRepository;
});

test('create persists a record and find retrieves it', function () {
    $user = $this->repository->create([
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => Hash::make('secret123'),
    ]);

    expect($user->exists)->toBeTrue()
        ->and($this->repository->find($user->id)?->email)->toBe('budi@example.com')
        ->and($this->repository->exists($user->id))->toBeTrue();
});

test('find returns null when the record is missing', function () {
    expect($this->repository->find(999))->toBeNull();
});

test('findOrFail throws when the record is missing', function () {
    $this->repository->findOrFail(999);
})->throws(ModelNotFoundException::class);

test('update modifies and returns the fresh record', function () {
    $user = User::factory()->create(['name' => 'Lama']);

    $updated = $this->repository->update($user->id, ['name' => 'Baru']);

    expect($updated->name)->toBe('Baru')
        ->and($updated->fresh()->name)->toBe('Baru');
});

test('delete removes the record', function () {
    $user = User::factory()->create();

    expect($this->repository->delete($user->id))->toBeTrue()
        ->and($this->repository->exists($user->id))->toBeFalse();
});

test('all paginates with the given per-page size', function () {
    User::factory()->count(5)->create();

    $page = $this->repository->all(perPage: 2);

    expect($page)->toHaveCount(2)
        ->and($page->total())->toBe(5);
});

test('all filters using a LIKE match by default', function () {
    User::factory()->count(3)->create();
    User::factory()->create(['name' => 'Zebra Corp']);

    $page = $this->repository->all(filters: ['name' => 'Zebra']);

    expect($page->total())->toBe(1)
        ->and($page->first()->name)->toBe('Zebra Corp');
});

test('range filters constrain the query by minimum and maximum', function () {
    $users = User::factory()->count(3)->create();

    expect($this->repository->all(filters: ['id_min' => $users->last()->id])->total())->toBe(1)
        ->and($this->repository->all(filters: ['id_max' => $users->first()->id])->total())->toBe(1);
});

test('all applies the provided sort', function () {
    User::factory()->create(['name' => 'Zebra']);
    User::factory()->create(['name' => 'Alpha']);

    $page = $this->repository->all(sort: ['name' => 'asc']);

    expect($page->first()->name)->toBe('Alpha');
});

test('getAll returns every matching record without pagination', function () {
    User::factory()->count(3)->create();

    expect($this->repository->getAll())->toHaveCount(3);
});

test('empty filters return every record', function () {
    User::factory()->count(3)->create();

    expect($this->repository->all()->total())->toBe(3);
});
