<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use UnexpectedValueException;

class MobileJwtTokenService
{
    private const ALGORITHM = 'HS256';
    private const CACHE_PREFIX = 'mobile_jwt:';

    public function issuePair(User $user): array
    {
        $now = time();
        $sessionId = Str::random(64);
        $accessTtl = max(60, (int) config('jwt.access_ttl', 900));
        $refreshTtl = max($accessTtl, (int) config('jwt.refresh_ttl', 2592000));

        return [
            'token_type' => 'Bearer',
            'access_token' => $this->encode($user, 'access', $sessionId, $now, $accessTtl),
            'refresh_token' => $this->encode($user, 'refresh', $sessionId, $now, $refreshTtl),
            'expires_in' => $accessTtl,
            'refresh_expires_in' => $refreshTtl,
        ];
    }

    public function decode(string $token, string $expectedUse): object
    {
        $claims = JWT::decode($token, new Key($this->signingKey(), self::ALGORITHM));

        if (($claims->iss ?? null) !== config('jwt.issuer')
            || ($claims->aud ?? null) !== config('jwt.audience')
            || ($claims->token_use ?? null) !== $expectedUse
            || ! isset($claims->sub, $claims->jti, $claims->sid, $claims->exp)
            || ! ctype_digit((string) $claims->sub)) {
            throw new UnexpectedValueException('Invalid mobile token claims.');
        }

        if ($this->isSessionRevoked((string) $claims->sid)
            || $this->isTokenRevoked((string) $claims->jti)) {
            throw new UnexpectedValueException('Mobile token has been revoked.');
        }

        return $claims;
    }

    public function consumeRefresh(object $claims): bool
    {
        $seconds = max(1, (int) $claims->exp - time());

        return Cache::add(self::CACHE_PREFIX.'used:'.$claims->jti, true, $seconds);
    }

    public function revokeSession(object $claims): void
    {
        $seconds = max(1, (int) $claims->exp - time());
        Cache::put(self::CACHE_PREFIX.'session:'.$claims->sid, true, $seconds);
    }

    public function isSessionRevoked(string $sessionId): bool
    {
        return Cache::has(self::CACHE_PREFIX.'session:'.$sessionId);
    }

    public function isTokenRevoked(string $tokenId): bool
    {
        return Cache::has(self::CACHE_PREFIX.'used:'.$tokenId);
    }

    private function encode(User $user, string $use, string $sessionId, int $now, int $ttl): string
    {
        return JWT::encode([
            'iss' => config('jwt.issuer'),
            'aud' => config('jwt.audience'),
            'sub' => (string) $user->getKey(),
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $ttl,
            'jti' => Str::random(64),
            'sid' => $sessionId,
            'token_use' => $use,
        ], $this->signingKey(), self::ALGORITHM);
    }

    private function signingKey(): string
    {
        $configuredSecret = (string) config('jwt.secret', '');
        if ($configuredSecret !== '') {
            return $configuredSecret;
        }

        $appKey = (string) config('app.key', '');
        if (str_starts_with($appKey, 'base64:')) {
            $appKey = base64_decode(substr($appKey, 7), true) ?: '';
        }

        if ($appKey === '') {
            throw new \RuntimeException('Set APP_KEY or JWT_SECRET before using mobile JWT authentication.');
        }

        return hash_hkdf('sha256', $appKey, 32, 'uttarakhand-mobile-jwt-v1');
    }
}
