<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $role = auth()->user()->role;
        if (!in_array($role, ['admin', 'guru'])) {
            abort(403, 'Akses ditolak! Hanya admin/guru yang bisa mengakses halaman ini.');
        }

        return $next($request);
    }
}