<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menginvalidasi sesi yang idle melebihi session.lifetime (menit).
 *
 * Setiap request dari pengguna terautentikasi memperbarui timestamp
 * `_last_activity`. Jika jeda sejak aktivitas terakhir melebihi masa
 * berlaku sesi, pengguna dikeluarkan dan sesinya dihapus total.
 */
class EnsureSessionNotExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $session = $request->session();
        $lastActivity = $session->get('_last_activity');
        $lifetimeSeconds = (int) config('session.lifetime', 120) * 60;

        if (is_int($lastActivity) && (time() - $lastActivity) > $lifetimeSeconds) {
            Auth::logout();
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('admin.login');
        }

        $session->put('_last_activity', time());

        return $next($request);
    }
}
