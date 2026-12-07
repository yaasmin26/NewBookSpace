<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    /**
     * Register a new library member account (default role: user) and issue a JWT token.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $username = isset($validated['username']) && trim((string) $validated['username']) !== ''
                ? trim((string) $validated['username'])
                : null;

            $user = new User([
                'name' => trim($validated['name']),
                'username' => $username,
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
            ]);
            $user->role = User::ROLE_USER;
            $user->save();

            Member::firstOrCreate(
                ['email' => $user->email],
                [
                    'user_id' => $user->id,
                    'member_code' => 'MBR-' . date('y') . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                    'name' => $user->name,
                ]
            );

            return $user;
        });

        $token = $this->guard()->login($user);

        return $this->respondWithToken($token, $user, 'Registrasi berhasil.', Response::HTTP_CREATED);
    }

    /**
     * Authenticate a user using email (or optional username/identifier) and return a JWT token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $loginValue = trim((string) ($validated['email'] ?? $validated['identifier'] ?? $validated['username'] ?? ''));
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $field === 'email' ? strtolower($loginValue) : $loginValue,
            'password' => $validated['password'],
        ];

        $token = $this->guard()->attempt($credentials);

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password yang Anda masukkan salah.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        /** @var User $user */
        $user = $this->guard()->user();

        return $this->respondWithToken($token, $user, 'Login berhasil.');
    }

    /**
     * Get the currently authenticated user profile.
     */
    public function profile(): JsonResponse
    {
        /** @var User $user */
        $user = $this->guard()->user();
        $user->load('member');

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * Alias for profile().
     */
    public function me(): JsonResponse
    {
        return $this->profile();
    }

    /**
     * Invalidate the current JWT token.
     */
    public function logout(): JsonResponse
    {
        $this->guard()->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    /**
     * Refresh the current JWT token.
     */
    public function refresh(): JsonResponse
    {
        $token = $this->guard()->refresh();
        /** @var User $user */
        $user = $this->guard()->user();

        return $this->respondWithToken($token, $user, 'Token berhasil diperbarui.');
    }

    /**
     * Format standard JWT authentication JSON response.
     */
    protected function respondWithToken(string $token, User $user, string $message, int $status = Response::HTTP_OK): JsonResponse
    {
        $user->loadMissing('member');

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => $this->guard()->factory()->getTTL() * 60,
                'user' => $user,
            ],
        ], $status);
    }

    protected function guard(): JWTGuard
    {
        /** @var JWTGuard */
        return auth('api');
    }
}
