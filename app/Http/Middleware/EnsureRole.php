<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // PERBAIKAN #1 (dashboard error / ERR_TOO_MANY_REDIRECTS):
        // Jika role user tidak dikenal (bukan 'owner' / 'admin'), sebelumnya middleware ini
        // mengarahkan ke /dashboard yang memakai middleware yang sama -> redirect tanpa akhir.
        // Sekarang user dengan role tak dikenal ditolak dengan 403 agar tidak loop.
        if ($user && ! in_array($user->role, ['owner', 'admin'], true)) {
            abort(403, 'Role akun tidak dikenali.');
        }

        if (! $user || $user->role !== $role) {
            // Admin yang membuka halaman pemilik diarahkan ke panel admin, dan sebaliknya.
            if ($user) {
                return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
