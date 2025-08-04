<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckPermissionMiddleware
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = auth()->user();

        // Log the user's permissions and the required permission
        Log::info('User Permissions: ', $user->permissions ?? []);
        Log::info('Required Permission: ', [$permission]);

        // Allow access if the user is an admin
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        // Check if the user has the required permission
        if (!$user || !$user->hasPermission($permission)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
