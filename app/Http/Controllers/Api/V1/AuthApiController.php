<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserRole;
use App\Support\MobileApiFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthApiController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', strtolower(trim($validated['email'])))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.',
                'errors' => [
                    'email' => ['The provided credentials do not match our records.'],
                ],
            ], 422);
        }

        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is currently ' . $user->status . '.',
            ], 403);
        }

        $user->update(['last_login_at' => now()]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'auth.login',
            'description' => 'User logged in via mobile API.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $tokenName = $validated['device_name'] ?? 'uno-mobile';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Signed in successfully.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => MobileApiFormatter::formatUser($user),
            ],
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['nullable', 'in:owner,renter'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
            'terms_accepted' => ['accepted'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $role = $validated['role'] ?? 'renter';

        $user = DB::transaction(function () use ($validated, $role, $request) {
            $created = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => $role,
                'status' => 'active',
            ]);

            UserRole::firstOrCreate(['user_id' => $created->id, 'role' => 'renter']);
            if ($role === 'owner') {
                UserRole::firstOrCreate(['user_id' => $created->id, 'role' => 'owner']);
            }

            UserProfile::create([
                'user_id' => $created->id,
                'phone' => $validated['phone'] ?? null,
                'city' => $validated['city'] ?? null,
            ]);

            ActivityLog::create([
                'user_id' => $created->id,
                'action' => 'auth.register',
                'description' => 'New ' . $created->role . ' account registered via mobile API.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $created;
        });

        $tokenName = $validated['device_name'] ?? 'uno-mobile';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Welcome to U.N.O! Your account has been created.',
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => MobileApiFormatter::formatUser($user),
            ],
        ], 201);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::sendResetLink(['email' => strtolower(trim($validated['email']))]);

        return response()->json([
            'success' => true,
            'message' => 'If an account exists for that email, a password reset link has been sent.',
            'data' => [
                'sent' => true,
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Your account is currently ' . $user->status . '.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => MobileApiFormatter::formatUser($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'auth.logout',
                'description' => 'User logged out via mobile API.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $token = $user->currentAccessToken();
            if ($token) {
                $token->delete();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Signed out successfully.',
        ]);
    }

    public function switchMode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:renter,owner'],
        ]);

        $user = $request->user();
        $mode = $validated['mode'];

        if (! $user->hasRole($mode)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to switch to ' . ucfirst($mode) . ' mode.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Switched to ' . ucfirst($mode) . ' mode.',
            'data' => [
                'active_mode' => $mode,
                'user' => MobileApiFormatter::formatUser($user, $mode),
            ],
        ]);
    }
}
