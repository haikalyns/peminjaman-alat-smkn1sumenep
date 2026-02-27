<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            abort(403, 'Belum login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            abort(
                403,
                'Akses ditolak. Role Anda: '
                . auth()->user()->role
                . '. Role yang dibutuhkan: '
                . implode(', ', $roles)
            );
        }

        return $next($request);
    }
}
