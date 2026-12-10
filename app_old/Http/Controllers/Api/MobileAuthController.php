<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use App\Services\MobileJwtTokenService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Throwable;

class MobileAuthController extends Controller
{
    public function __construct(private readonly MobileJwtTokenService $tokens)
    {
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'digits:10', 'unique:user_details,mobile'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'dob' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'digits:6'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = DB::transaction(function () use ($request, $validated): User {
            $user = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
            ]);

            $imageName = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Str::uuid().'.'.$image->extension();
                File::ensureDirectoryExists(public_path('uploads/users'));
                $image->move(public_path('uploads/users'), $imageName);
            }

            UserDetail::query()->create([
                'user_id' => $user->id,
                'mobile' => $validated['mobile'],
                'gender' => $validated['gender'],
                'dob' => $validated['dob'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'country' => $validated['country'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'image' => $imageName,
                'status' => 1,
            ]);

            return $user;
        });

        event(new Registered($user));

        return $this->tokenResponse($user, 201, 'Account created successfully.');
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();
        if (! $user || $user->role !== 'user' || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return $this->tokenResponse($user, 200, 'Login successful.');
    }

    public function refresh(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        try {
            $claims = $this->tokens->decode($validated['refresh_token'], 'refresh');
        } catch (Throwable) {
            return response()->json(['message' => 'The refresh token is invalid, expired, or revoked.'], 401);
        }

        if (! $this->tokens->consumeRefresh($claims)) {
            return response()->json(['message' => 'The refresh token has already been used.'], 401);
        }

        $user = User::query()->find($claims->sub);
        if (! $user || $user->role !== 'user') {
            $this->tokens->revokeSession($claims);

            return response()->json(['message' => 'The refresh token is invalid, expired, or revoked.'], 401);
        }

        $this->tokens->revokeSession($claims);

        return $this->tokenResponse($user, 200, 'Tokens refreshed successfully.');
    }

    public function logout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        try {
            $claims = $this->tokens->decode($validated['refresh_token'], 'refresh');
        } catch (Throwable) {
            return response()->json(['message' => 'The refresh token is invalid, expired, or already revoked.'], 401);
        }

        $this->tokens->consumeRefresh($claims);
        $this->tokens->revokeSession($claims);

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->loadMissing('detail');

        return response()->json(['user' => $user]);
    }

    private function tokenResponse(User $user, int $status, string $message): JsonResponse
    {
        $user->loadMissing('detail');

        return response()->json([
            'message' => $message,
            'user' => $user,
            ...$this->tokens->issuePair($user),
        ], $status);
    }
}
