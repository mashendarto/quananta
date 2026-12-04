<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Jika belum login, redirect ke login
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Cek role - hanya admin atau editor yang diizinkan
        $user = Auth::user();

        if (! $user->hasAnyRole(['admin', 'editor'])) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
