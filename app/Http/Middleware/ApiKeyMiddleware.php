<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY') ?? $request->query('api_key');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API Key manquante !'
            ], 401);
        }

        $commercant = User::where('api_key', $apiKey)
            ->where('role', 'commercant')
            ->first();

        if (!$commercant) {
            return response()->json([
                'success' => false,
                'message' => 'API Key invalide !'
            ], 403);
        }

        $request->attributes->set('commercant', $commercant);

        return $next($request);
    }
}