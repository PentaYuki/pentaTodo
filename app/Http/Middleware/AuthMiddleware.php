<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\JwtService;
use App\Models\User;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $authHeader = $request->header('Authorization');
        
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $request->input('token');
            if (!$token) {
                return response()->json(['error' => 'Unauthorized: Token missing'], 401);
            }
        } else {
            $token = $matches[1];
        }

        $payload = JwtService::validateToken($token);
        if (!$payload) {
            return response()->json(['error' => 'Unauthorized: Token invalid or expired'], 401);
        }

        $user = User::find($payload['sub']);
        if (!$user) {
            return response()->json(['error' => 'Unauthorized: User not found'], 401);
        }

        // Login user for the duration of the request
        auth()->login($user);

        return $next($request);
    }
}
