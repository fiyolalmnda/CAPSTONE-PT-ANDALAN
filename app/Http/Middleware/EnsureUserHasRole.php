<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Pastikan pengguna telah login, berstatus Aktif, dan memiliki salah satu role slug yang diizinkan.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Sesi berakhir. Silakan masuk terlebih dahulu.',
                ], 401);
            }

            return redirect()->guest(route('login'));
        }

        if ($user->status !== null && $user->status !== 'Aktif') {
            Auth::logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.',
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.',
            ]);
        }

        $user->loadMissing('role');
        $slug = $user->role?->slug;

        if (! empty($roles) && (! $slug || ! in_array($slug, $roles, true))) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk tindakan ini.',
                ], 403);
            }

            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}

