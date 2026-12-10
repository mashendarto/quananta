<?php

use App\Models\User;
use App\Support\Totp;
use App\Support\TwoFactor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Role::findOrCreate('admin', 'web');
});

/**
 * One password for the whole file, so a typo cannot make a test pass or fail
 * for the wrong reason.
 */
function twoFactorTestPassword(): string
{
    return 'correct-horse-battery-staple';
}

function adminWithTwoFactor(string $secret): User
{
    return User::factory()->create([
        'password' => Hash::make(twoFactorTestPassword()),
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
    ])->assignRole('admin');
}

test('confirming two-factor issues eight recovery codes stored only as hashes', function () {
    $user = User::factory()->create()->assignRole('admin');

    $this->actingAs($user)->post(route('admin.security.2fa.enable'));
    $user->refresh();

    $response = $this->actingAs($user)
        ->post(route('admin.security.2fa.confirm'), ['code' => Totp::now($user->two_factor_secret)]);

    $response->assertSessionHasNoErrors()->assertSessionHas('recovery_codes');

    $plainCodes = session('recovery_codes');
    $stored = $user->refresh()->two_factor_recovery_codes;

    expect($plainCodes)->toHaveCount(8)
        ->and($stored)->toHaveCount(8);

    // What is stored must not be the printable code, and each stored value must
    // verify against its plaintext counterpart.
    expect($stored)->not->toContain($plainCodes[0]);
    // Stored hashes are computed over the normalized (dash-free) code.
    expect(Hash::check(str_replace('-', '', $plainCodes[0]), $stored[0]))->toBeTrue();
});

test('the code used to confirm setup cannot be replayed at login', function () {
    $user = User::factory()->create([
        'password' => Hash::make(twoFactorTestPassword()),
    ])->assignRole('admin');

    $this->actingAs($user)->post(route('admin.security.2fa.enable'));
    $user->refresh();

    $setupCode = Totp::now($user->two_factor_secret);

    $this->actingAs($user)
        ->post(route('admin.security.2fa.confirm'), ['code' => $setupCode])
        ->assertSessionHasNoErrors();

    $this->post(route('admin.logout'));

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()])
        ->assertRedirect(route('admin.two-factor.challenge'));

    $this->post(route('admin.two-factor.verify'), ['code' => $setupCode])
        ->assertSessionHasErrors('code');

    expect(auth()->check())->toBeFalse();
});

test('the security page shows the pending secret and the recovery-code state', function () {
    $user = User::factory()->create()->assignRole('admin');

    $this->actingAs($user)->post(route('admin.security.2fa.enable'));
    $user->refresh();

    $this->actingAs($user)->get(route('admin.security.index'))
        ->assertOk()
        ->assertSeeText('otpauth URI')
        ->assertSee($user->two_factor_secret, false);

    $user->forceFill([
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => TwoFactor::hashRecoveryCodes(TwoFactor::generateRecoveryCodes()),
    ])->save();

    $this->actingAs($user->refresh())->get(route('admin.security.index'))
        ->assertOk()
        ->assertSeeText('Tersisa')
        ->assertSee(route('admin.security.recovery-codes.regenerate'), false);
});

test('a recovery code logs in exactly once', function () {
    $user = adminWithTwoFactor(Totp::generateSecret());
    $plainCodes = TwoFactor::generateRecoveryCodes();

    $user->forceFill(['two_factor_recovery_codes' => TwoFactor::hashRecoveryCodes($plainCodes)])->save();

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()])
        ->assertRedirect(route('admin.two-factor.challenge'));

    $this->post(route('admin.two-factor.verify'), ['code' => $plainCodes[0]])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.dashboard'));

    expect(auth()->check())->toBeTrue();

    $this->post(route('admin.logout'));
    expect(auth()->check())->toBeFalse();

    // The same code must not open a second session.
    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()])
        ->assertRedirect(route('admin.two-factor.challenge'));

    $this->post(route('admin.two-factor.verify'), ['code' => $plainCodes[0]])
        ->assertSessionHasErrors('code');

    expect(auth()->check())->toBeFalse();
});

test('a recovery code is accepted without its dashes and in lower case', function () {
    $user = adminWithTwoFactor(Totp::generateSecret());
    $plainCodes = TwoFactor::generateRecoveryCodes();

    $user->forceFill(['two_factor_recovery_codes' => TwoFactor::hashRecoveryCodes($plainCodes)])->save();

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()]);

    $this->post(route('admin.two-factor.verify'), [
        'code' => strtolower(str_replace('-', '', $plainCodes[1])),
    ])->assertSessionHasNoErrors();

    expect(auth()->check())->toBeTrue();
});

test('a totp code cannot be replayed within its validity window', function () {
    $secret = Totp::generateSecret();
    $user = adminWithTwoFactor($secret);
    $code = Totp::now($secret);

    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()])
        ->assertRedirect(route('admin.two-factor.challenge'));

    $this->post(route('admin.two-factor.verify'), ['code' => $code])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.dashboard'));

    expect(auth()->check())->toBeTrue();

    $this->post(route('admin.logout'));

    // Same six digits, same 30-second window: the step was already consumed.
    $this->post(route('admin.login'), ['email' => $user->email, 'password' => twoFactorTestPassword()])
        ->assertRedirect(route('admin.two-factor.challenge'));

    $this->post(route('admin.two-factor.verify'), ['code' => $code])
        ->assertSessionHasErrors('code');

    expect(auth()->check())->toBeFalse();
});

test('a code whose step is not newer than the last accepted one is rejected', function () {
    $secret = Totp::generateSecret();
    $user = adminWithTwoFactor($secret);

    // Pretend a later step was already accepted (e.g. the clock moved back).
    // The current code still matches cryptographically, so only the replay
    // guard can reject it.
    $user->forceFill(['two_factor_last_used_step' => intdiv(time(), 30) + 1])->save();
    $code = Totp::now($secret);

    expect(Totp::verify($secret, $code))->toBeTrue()
        ->and(TwoFactor::verify($user->refresh(), $code))->toBeFalse();
});

test('regenerating recovery codes requires the password and invalidates the old set', function () {
    $user = adminWithTwoFactor(Totp::generateSecret());
    $oldCodes = TwoFactor::generateRecoveryCodes();

    $user->forceFill(['two_factor_recovery_codes' => TwoFactor::hashRecoveryCodes($oldCodes)])->save();

    $this->actingAs($user)
        ->post(route('admin.security.recovery-codes.regenerate'), ['password' => 'definitely-wrong'])
        ->assertSessionHasErrors('password');

    expect(Hash::check(str_replace('-', '', $oldCodes[0]), $user->refresh()->two_factor_recovery_codes[0]))->toBeTrue();

    $this->actingAs($user)
        ->post(route('admin.security.recovery-codes.regenerate'), ['password' => twoFactorTestPassword()])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('recovery_codes');

    $newCodes = session('recovery_codes');
    $stored = $user->refresh()->two_factor_recovery_codes;

    expect($newCodes)->toHaveCount(8)
        ->and($stored)->toHaveCount(8)
        ->and(Hash::check(str_replace('-', '', $oldCodes[0]), $stored[0]))->toBeFalse();
});

test('disabling two-factor clears the recovery codes and replay state', function () {
    $user = adminWithTwoFactor(Totp::generateSecret());

    $user->forceFill([
        'two_factor_recovery_codes' => TwoFactor::hashRecoveryCodes(TwoFactor::generateRecoveryCodes()),
        'two_factor_last_used_step' => 12345,
    ])->save();

    $this->actingAs($user)
        ->post(route('admin.security.2fa.disable'), ['password' => twoFactorTestPassword()])
        ->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->hasTwoFactorEnabled())->toBeFalse()
        ->and($user->two_factor_recovery_codes)->toBeNull()
        ->and($user->two_factor_last_used_step)->toBeNull();
});
