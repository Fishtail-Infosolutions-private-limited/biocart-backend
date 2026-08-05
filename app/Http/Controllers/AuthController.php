<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class `AuthController extends Controller
{
    /**
     * Register a new user (default role: influencer)
     */
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'username' => $this->generateUniqueUsername($validated['name']),
                'password' => Hash::make($validated['password']),
            ]);

            // Find role explicitly with guard
            $role = Role::findByName('influencer', 'web');
            $user->assignRole($role);

            $user->profile()->create([]);

            return $user;
        });

        event(new Registered($user));

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user'    => new UserResource($user),
            'token'   => $token,
            'message' => 'Registration successful. Please verify your email.',
        ], 201);
    }

    /**
     * Login with email/password (only if email verified)
     */
    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['No account found with this email address.'],
            ]);
        }


        if (is_null($user->password)) {
            throw ValidationException::withMessages([
                'email' => ['This account uses Google Sign-In. Please use "Login with Google" or reset your password.'],
            ]);
        }

        if (!Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided password is incorrect.'],
            ]);
        }

        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Please verify your email address first.',
                'requires_verification' => true,
                'email' => $user->email, // <-- Return email for frontend
            ], 403);
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user'  => new UserResource($user),
            'token' => $token,
        ]);
    }

    /**
     * Redirect to Google OAuth
     */
    public function googleRedirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function googleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'Google authentication failed. Please try again.',
            ], 400);
        }

        $user = DB::transaction(function () use ($googleUser) {
            // 1. Find by google_id
            $user = User::where('google_id', $googleUser->id)->first();

            // 2. If not found, try by email (merge accounts)
            if (!$user) {
                $user = User::where('email', strtolower($googleUser->email))->first();
                if ($user) {
                    // Link google_id to existing account (do NOT update avatar)
                    $user->update(['google_id' => $googleUser->id]);
                }
            }

            // 3. Create new user if none exists
            if (!$user) {
                $user = User::create([
                    'name'      => $googleUser->name,
                    'email'     => strtolower($googleUser->email),
                    'google_id' => $googleUser->id,
                    'username'  => $this->generateUniqueUsername($googleUser->name),
                    'password'  => null, // Google-only user
                ]);

                $user->assignRole('influencer');
                $user->markEmailAsVerified();

                // Create empty profile
                $user->profile()->create([]);
            }

            // Ensure email is verified (in case of existing unverified user)
            if (!$user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }

            return $user;
        });

        // Revoke old tokens
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        // Return JSON for frontend (Next.js will handle redirection)
        return response()->json([
            'user'     => new UserResource($user),
            'token'    => $token,
            'provider' => 'google',
        ]);
    }

    /**
     * Logout (revoke current token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        return response()->json([
            'user' => new UserResource($request->user()->load('profile')),
        ]);
    }

    /**
     * Generate a unique username based on the provided name.
     * (e.g., "John Doe" → "johndoe", "johndoe1", etc.)
     */
    private function generateUniqueUsername(string $name): string
    {
        // Remove special characters and spaces, convert to lowercase
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $base = $base ?: 'user'; // fallback if name is empty

        $username = $base;
        $suffix = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $suffix++;
        }
        return $username;
    }
}
