<?php

namespace App\Services;

use Illuminate\Support\Str;

class JwtService
{
    /**
     * Buat JWT HS256.
     *
     * @param array<string,mixed> $payload
     */
    public function createToken(array $payload, int $ttlMinutes = 30): string
    {
        $now = time();

        $payload['iat'] = $payload['iat'] ?? $now;
        $payload['exp'] = $payload['exp'] ?? ($now + ($ttlMinutes * 60));

        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256',
        ];

        $segments = [
            $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES)),
            $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES)),
        ];

        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, $this->secret(), true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$h, $p, $s] = $parts;

        $signingInput = $h . '.' . $p;
        $expected = hash_hmac('sha256', $signingInput, $this->secret(), true);
        $sig = $this->base64UrlDecode($s);

        if (!is_string($sig) || !hash_equals($expected, $sig)) {
            return null;
        }

        $payloadJson = $this->base64UrlDecode($p);
        if (!is_string($payloadJson)) {
            return null;
        }

        $payload = json_decode($payloadJson, true);
        if (!is_array($payload)) {
            return null;
        }

        if (isset($payload['exp']) && is_numeric($payload['exp'])) {
            if (time() > (int) $payload['exp']) {
                return null;
            }
        }

        return $payload;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'));
    }

    private function secret(): string
    {
        $secret = (string) env('JWT_SECRET', '');
        if ($secret !== '') {
            return $secret;
        }

        // fallback ke APP_KEY
        $appKey = (string) config('app.key', '');
        if (Str::startsWith($appKey, 'base64:')) {
            $decoded = base64_decode(substr($appKey, 7), true);
            return $decoded !== false ? $decoded : $appKey;
        }

        return $appKey;
    }
}
