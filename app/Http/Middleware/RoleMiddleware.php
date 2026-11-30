<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request checking allowed user roles.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        if (!in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Forbidden: You do not have permission to access this resource.',
                    'required_roles' => $roles,
                    'your_role' => $user->role
                ], 403);
            }
            abort(403, 'Forbidden: Insufficient privileges for this action.');
        }

        return $next($request);
    }
}
