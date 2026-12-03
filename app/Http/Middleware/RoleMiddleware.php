<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            if ($request->is('admin*') || $request->is('owner*')) {
                return redirect()->route('staff.login')
                    ->with('error', 'Silakan login melalui portal staf terlebih dahulu.');
            }
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Akses ditolak. Peran akun Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
