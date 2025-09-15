<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = JWTAuth::parseToken()->authenticate();
        $payload = JWTAuth::parseToken()->getPayload();

        $role = $payload->get('role');

        if (!$role || !in_array($role, $roles)) {
            return response()->json(['status' => 'Unauthorized, role tidak sesuai'], 403);
        }

        return $next($request);
    }
}
