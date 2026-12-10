<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('database seeder provisions a working local admin login', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@quananta.com')->sole();

    expect($admin->hasRole('admin', 'web'))->toBeTrue();
    expect(Role::where('name', 'editor')->where('guard_name', 'web')->exists())->toBeTrue();

    $this->post(route('admin.login'), [
        'email' => 'admin@quananta.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
    $this->get(route('admin.dashboard'))->assertOk();
    $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
    $this->assertGuest();
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

test('repeated seeding preserves existing passwords and unrelated users', function () {
    $unrelated = User::factory()->create();
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('email', 'admin@quananta.com')->sole();
    $admin->update(['password' => 'a-changed-local-password']);
    $passwordHash = $admin->fresh()->password;

    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(2);
    expect(User::find($unrelated->id))->not->toBeNull();
    expect($admin->fresh()->password)->toBe($passwordHash);
    expect(Hash::check('a-changed-local-password', $admin->fresh()->password))->toBeTrue();
    expect(Role::count())->toBe(2);
    expect($admin->fresh()->roles()->count())->toBe(1);
});

test('seeding assigns the admin role to an existing local account without resetting it', function () {
    $admin = User::factory()->create([
        'email' => 'admin@quananta.com',
        'password' => 'existing-local-password',
    ]);
    $passwordHash = $admin->password;

    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(1);
    expect($admin->fresh()->password)->toBe($passwordHash);
    expect($admin->fresh()->hasRole('admin', 'web'))->toBeTrue();
});

test('demo admin is not seeded outside local and testing environments', function (string $environment) {
    $this->app->instance('env', $environment);

    $this->seed(DatabaseSeeder::class, ['--force' => true]);

    expect(User::count())->toBe(0);
    expect(Role::count())->toBe(0);
})->with(['production', 'staging']);
