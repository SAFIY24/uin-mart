<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminArea
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $user = $request->user();

        // Pengguna biasa tetap dapat mengakses toko
        if (!$user || $user->role !== 'admin') {
            return $next($request);
        }

        // Admin hanya dapat mengakses halaman admin
        if (
            $request->is('admin', 'admin/*')
            || $request->routeIs('logout')
        ) {
            return $next($request);
        }

        // Menolak akses API dan perubahan data di luar admin
        if (
            $request->expectsJson()
            || !$request->isMethodSafe()
        ) {
            abort(403, 'Admin hanya dapat mengakses area admin.');
        }

        // Mengarahkan admin kembali ke dashboard
        return redirect()->route('admin.index');
    }
}