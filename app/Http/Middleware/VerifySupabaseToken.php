<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

/**
 * VerifySupabaseToken
 *
 * Validates the Bearer JWT token issued by Supabase Auth.
 * Attaches the decoded Supabase user ID to the request.
 *
 * Usage: Apply this middleware to protected API routes.
 */
class VerifySupabaseToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['error' => 'Unauthorized — No token provided'], 401);
        }

        try {
            // Verify token via Supabase Auth API (getUser endpoint)
            $supabaseUrl = config('services.supabase.url');
            $serviceKey  = config('services.supabase.service_key');

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'apikey'        => $serviceKey,
            ])->get("{$supabaseUrl}/auth/v1/user");

            if (! $response->successful()) {
                return response()->json(['error' => 'Unauthorized — Invalid token'], 401);
            }

            $user = $response->json();

            // Attach user info to request for controller use
            $request->attributes->set('supabase_user_id', $user['id']);
            $request->attributes->set('supabase_user_email', $user['email'] ?? '');
            $request->attributes->set('supabase_user_role', $user['user_metadata']['role'] ?? 'employee');

        } catch (\Exception $e) {
            return response()->json(['error' => 'Unauthorized — Token verification failed'], 401);
        }

        return $next($request);
    }
}
