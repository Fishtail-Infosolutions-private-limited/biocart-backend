<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    use ApiResponse;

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

            $role = Role::findByName('influencer', 'web');
            $user->assignRole($role);
            $user->profile()->create([]);

            return $user;
        });

        event(new Registered($user));

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse(
            [
                'user'  => new UserResource($user),
                'token' => $token,
            ],
            'Registration successful. Please verify your email.',
            201
        );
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

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been suspended. Please contact support.'],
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
            return $this->errorResponse(
                'Please verify your email address first.',
                [
                    'requires_verification' => true,
                    'email' => $user->email,
                ],
                403
            );
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        $user->loadMissing('roles');

        return $this->successResponse(
            [
                'user'  => new UserResource($user),
                'token' => $token,
            ],
            'Login successful.'
        );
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
            return $this->errorResponse(
                'Google authentication failed. Please try again.',
                null,
                400
            );
        }

        $user = DB::transaction(function () use ($googleUser) {
            // 1. Find by google_id
            $user = User::where('google_id', $googleUser->id)->first();

            // 2. If not found, try by email (merge accounts)
            if (!$user) {
                $user = User::where('email', strtolower($googleUser->email))->first();
                if ($user) {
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
                    'password'  => null,
                ]);

                $user->assignRole('influencer');
                $user->markEmailAsVerified();
                $user->profile()->create([]);
            }

            // Ensure email is verified
            if (!$user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }

            return $user;
        });

        $token = $user->createToken('auth_token')->plainTextToken;
        $user->loadMissing('roles');

        if (request()->wantsJson() || request()->ajax()) {
            return $this->successResponse(
                [
                    'user'     => new UserResource($user),
                    'token'    => $token,
                    'provider' => 'google',
                ],
                'Google login successful.'
            );
        }

        $frontendUrl = env('APP_FRONTEND_URL', 'http://localhost:3000');
        $userData = json_encode(new UserResource($user));
        return redirect($frontendUrl . '/auth/google/callback?token=' . $token . '&user=' . urlencode($userData));
    }

    /**
     * Logout (revoke current token)
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->successResponse(null, 'Logged out successfully.');
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        $user = $request->user()->load('profile');
        return $this->successResponse(
            ['user' => new UserResource($user)],
            'User retrieved successfully.'
        );
    }

    /**
     * Generate a unique username based on the provided name.
     */
    private function generateUniqueUsername(string $name): string
    {
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name));
        $base = $base ?: 'user';

        $username = $base;
        $suffix = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $suffix++;
        }
        return $username;
    }
    
    public function changePassword(ChangePasswordRequest $request) {
        $user = $request->user();

    // Check if user has a password (Google-only users don't)
        if (is_null($user->password)) {
            return $this->errorResponse(
                'This account uses Google Login. Please use "Forgot Password" instead.',
                null,
                400
            );
        }

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return $this->errorResponse(
                'Current password is incorrect.',
                null,
                400
            );
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();


    return $this->successResponse(null, 'Password changed successfully.');
    }
}
