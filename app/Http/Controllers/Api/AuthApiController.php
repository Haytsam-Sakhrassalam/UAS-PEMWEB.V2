<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class AuthApiController extends Controller
{
    public function register(Request $request)
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        if (!$this->usernameLooksValid($username) || trim($password) === '' || mb_strlen($password) <= 8) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        $normalized = strtolower(trim($username));
        if (User::where('email', $normalized)->exists()) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        $user = User::create([
            'email' => $normalized,
            'hashed_password' => Crypt::encryptString($password),
            'created_at' => now(),
            'reset_token' => null,
        ]);

        $token = app(JwtService::class)->createToken([
            'sub' => $user->id,
            'email' => $user->email,
        ], 30);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => 30 * 60,
        ]);
    }

    public function login(Request $request)
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        if (!$this->usernameLooksValid($username) || trim($password) === '' || mb_strlen($password) <= 8) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        $normalized = strtolower(trim($username));
        $user = User::where('email', $normalized)->first();
        if (!$user) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        try {
            $plain = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        if (!hash_equals($plain, $password)) {
            return response()->json([
                'message' => 'username/password incorrect',
            ], 422);
        }

        $token = app(JwtService::class)->createToken([
            'sub' => $user->id,
            'email' => $user->email,
        ], 30);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => 30 * 60,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'payload' => $request->attributes->get('jwt_payload'),
        ]);
    }

    private function usernameLooksValid(string $username): bool
    {
        $username = trim($username);
        if ($username === '') {
            return false;
        }

        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', $username);
        if (count($parts) !== 2) {
            return false;
        }

        $domain = strtolower($parts[1]);
        if ($domain === 'ganteng.com') {
            return false;
        }

        if (!str_contains($domain, '.')) {
            return false;
        }

        return true;
    }
}
