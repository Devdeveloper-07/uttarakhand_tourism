<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\MobileJwtTokenService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class AuthenticateMobileJwt
{
    public function __construct(private readonly MobileJwtTokenService $tokens)
    {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $token = $request->bearerToken();
        if (! $token) {
            return $this->unauthorized();
        }

        try {
            $claims = $this->tokens->decode($token, 'access');
        } catch (Throwable) {
            return $this->unauthorized();
        }

        $user = User::query()->find($claims->sub);
        if (! $user || $user->role !== 'user') {
            return $this->unauthorized();
        }

        $request->attributes->set('mobile_jwt_claims', $claims);
        $request->setUserResolver(static fn () => $user);

        return $next($request);
    }

    private function unauthorized(): JsonResponse
    {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }
}
