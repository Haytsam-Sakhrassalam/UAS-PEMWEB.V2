<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $auth = (string) $request->header('Authorization', '');
        if (!preg_match('/^Bearer\s+(.*)$/i', $auth, $m)) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        $token = trim($m[1]);
        $service = app(JwtService::class);
        $payload = $service->verify($token);

        if (!$payload) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        // Simpan payload agar bisa dipakai controller
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
