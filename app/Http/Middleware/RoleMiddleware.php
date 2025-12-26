<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        // Reject santri explicitly if needed
        if ($user->hasRole('santri')) {
            abort(403, 'Santri tidak memiliki akses ke sistem. Data santri dikelola oleh Admin dan Ustadz.');
        }

        if (! $user->hasRole($role)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}

