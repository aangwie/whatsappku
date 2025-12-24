<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key') ?? $request->input('api_key');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'API key is required'
            ], 401);
        }

        $user = User::where('api_key', $apiKey)->where('is_active', true)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => 'Invalid API key'
            ], 401);
        }

        // Attach user to request for later use
        $request->merge(['api_user' => $user]);

        return $next($request);
    }
}
