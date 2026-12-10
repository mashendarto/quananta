<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\LoginThrottle;
use App\Support\TwoFactor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function login(Request $request): mixed
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle login request.
     */
    public function authenticate(Request $request): mixed
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Checked here rather than by the route middleware: a middleware hit
        // charges every request, including a correct password, which lets five
        // requests a minute from anywhere keep the real admin locked out.
        LoginThrottle::check($request);

        if (! Auth::attempt($validated, $request->boolean('remember'))) {
            // Only a rejected password spends quota.
            LoginThrottle::hit($request);

            throw ValidationException::withMessages([
                'email' => ['Email atau password yang Anda masukkan salah.'],
            ]);
        }

        // The password was proven, so the account and address buckets go back
        // to full. Otherwise normal logins behind one NAT would drain the
        // shared address budget and eventually lock the whole office out.
        LoginThrottle::clear($request);

        $user = Auth::user();

        if ($user->hasTwoFactorEnabled()) {
            Auth::logout();
            $request->session()->put('login.2fa.id', $user->getKey());
            $request->session()->put('login.2fa.remember', $request->boolean('remember'));

            return redirect()->route('admin.two-factor.challenge');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Show the two-factor challenge screen.
     */
    public function showChallenge(Request $request): mixed
    {
        if (! $request->session()->has('login.2fa.id')) {
            return redirect()->route('admin.login');
        }

        return view('admin.auth.two-factor-challenge');
    }

    /**
     * Verify the TOTP code and finish the login.
     */
    public function verifyChallenge(Request $request): mixed
    {
        // A recovery code is 11 characters with its dash (XXXXX-XXXXX), so the
        // ceiling is above that while still bounding the input.
        $request->validate(['code' => ['required', 'string', 'max:20']]);

        $userId = $request->session()->pull('login.2fa.id');
        $user = $userId ? User::find($userId) : null;

        if (! $user || ! $this->passesSecondFactor($user, $request->string('code')->toString())) {
            if ($userId) {
                $request->session()->put('login.2fa.id', $userId);
            }

            throw ValidationException::withMessages([
                'code' => ['Kode autentikasi tidak valid.'],
            ]);
        }

        Auth::login($user, $request->session()->pull('login.2fa.remember', false));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * A six-digit input is a TOTP code; anything else is treated as a recovery
     * code. Deciding on the raw shape matters — a recovery code can contain six
     * digits among its letters, and digit-stripping would misroute it.
     */
    private function passesSecondFactor(User $user, string $code): bool
    {
        $code = trim($code);

        if (preg_match('/^\d{6}$/', $code) === 1) {
            return TwoFactor::verify($user, $code);
        }

        return TwoFactor::verifyRecoveryCode($user, $code);
    }

    /**
     * Log out the user.
     */
    public function logout(Request $request): mixed
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Show the dashboard.
     */
    public function dashboard(): mixed
    {
        return view('admin.dashboard');
    }
}
