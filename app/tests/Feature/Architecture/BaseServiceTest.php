<?php

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeService(array $fillable = []): BaseService
{
    return new class(new UserRepository, $fillable) extends BaseService
    {
        public function __construct(UserRepository $repository, array $fillable)
        {
            parent::__construct($repository);
            $this->fillable = $fillable;
        }
    };
}

test('create filters data down to fillable attributes', function () {
    $service = makeService(fillable: ['name', 'email', 'password']);

    $user = $service->create([
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => 'secret123',
        'remember_token' => 'should-be-stripped',
    ]);

    expect($user->name)->toBe('Budi')
        ->and($user->email)->toBe('budi@example.com')
        ->and($user->remember_token)->toBeNull();
});

test('create keeps all data when fillable is empty', function () {
    $service = makeService();

    $user = $service->create([
        'name' => 'Sari',
        'email' => 'sari@example.com',
        'password' => 'secret123',
    ]);

    expect($user->exists)->toBeTrue()
        ->and($user->email)->toBe('sari@example.com');
});

test('update filters data down to fillable attributes', function () {
    $service = makeService(fillable: ['name', 'remember_token']);
    $user = User::factory()->create(['name' => 'Lama']);

    $updated = $service->update($user->id, [
        'name' => 'Baru',
        'email' => 'hacked@example.com',
    ]);

    expect($updated->name)->toBe('Baru')
        ->and($updated->fresh()->email)->not->toBe('hacked@example.com');
});

test('delete is blocked by the authorizeDelete hook', function () {
    $service = new class(new UserRepository) extends BaseService
    {
        protected function authorizeDelete(int|string $id): void
        {
            throw new RuntimeException('Deletion blocked by policy');
        }
    };

    $user = User::factory()->create();

    $service->delete($user->id);
})->throws(RuntimeException::class, 'Deletion blocked by policy');

test('delete succeeds when no authorization blocks it', function () {
    $service = makeService();
    $user = User::factory()->create();

    expect($service->delete($user->id))->toBeTrue();
});

test('service exposes its underlying repository', function () {
    $repository = new UserRepository;
    $service = new class($repository) extends BaseService {};

    expect($service->getRepository())->toBe($repository);
});

test('service delegates find operations to the repository', function () {
    $service = makeService();
    $user = User::factory()->create();

    expect($service->find($user->id)?->id)->toBe($user->id)
        ->and($service->findOrFail($user->id)->id)->toBe($user->id)
        ->and($service->exists($user->id))->toBeTrue();
});
