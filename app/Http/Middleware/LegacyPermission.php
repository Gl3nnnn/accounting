<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LegacyPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!Auth::check()) {
            abort(401);
        }

        $user = Auth::user();

        // Admin always has access
        if ($user->isAdmin()) {
            return $next($request);
        }

        $loginType = $user->loginType;

        if (!$loginType) {
            abort(403, 'User has no login type assigned.');
        }

        // Check the specific permission flag
        // Maps to columns in login_type: accounting, hris, purchasing, etc.
        if (isset($loginType->$permission) && $loginType->$permission === 'Y') {
            return $next($request);
        }

        // Fallback for special case: if permission is 'is_admin' (though already checked above)
        if ($permission === 'is_admin' && $user->isAdmin()) {
            return $next($request);
        }

        abort(403, 'Unauthorized access - Missing ' . $permission . ' permission.');
    }
}
