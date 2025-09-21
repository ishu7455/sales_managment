<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role      Required role (e.g., admin, manager)
     * @param  string|null  $guard Optional guard
     */
    public function handle(Request $request, Closure $next, string $role, string $guard = null)
    {
        if ($guard) {
            if (!Auth::guard($guard)->check()) {
                return redirect()->route($guard . '.login');
            }
            $user = Auth::guard($guard)->user();
        } else {
            if (!Auth::check()) {
                return redirect()->route('login');
            }
            $user = Auth::user();
        }

        if (isset($user->role)) {
            $userRole = is_string($user->role) ? $user->role : $user->role->name;
        } else {
            abort(403, 'Role not found for user');
        }

        // Check role
        if ($userRole !== $role) {
            abort(403, 'Unauthorized - insufficient permissions');
        }

        return $next($request);
    }
}
