<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // CEK LOGIN DAN ROLE
        if (
            !auth()->check() ||
            auth()->user()->role !== $role
        ) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        // CEK KHUSUS STATUS RESELLER
        if (
            $role === 'reseller' &&
            auth()->user()->reseller_status !== 'approved'
        ) {
            abort(403, 'Akun reseller kamu belum disetujui oleh admin.');
        }

        return $next($request);
    }
}
