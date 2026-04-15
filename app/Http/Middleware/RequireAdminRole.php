<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * RequireAdminRole
 *
 * After VerifySupabaseToken runs, checks that the
 * authenticated user has 'admin' role in the profiles table.
 */
class RequireAdminRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userId = $request->attributes->get('supabase_user_id');

        if (! $userId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = DB::table('profiles')
            ->where('id', $userId)
            ->where('is_active', true)
            ->first();

        if (! $profile) {
            return response()->json(['error' => 'User profile not found'], 403);
        }

        // If specific roles are passed, check membership
        $allowedRoles = count($roles) > 0 ? $roles : ['admin'];

        if (! in_array($profile->role, $allowedRoles)) {
            return response()->json([
                'error'    => 'Forbidden',
                'message'  => "Required role: " . implode(' or ', $allowedRoles),
            ], 403);
        }

        // Attach role to request
        $request->attributes->set('user_role', $profile->role);

        return $next($request);
    }
}
