<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    use ApiResponse;

    public function forgot(ForgotPasswordRequest $request)
    {
        $validated = $request->validated();

        $status = Password::sendResetLink([
            'email' => $validated['email'],
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return $this->successResponse(
                null,
                'Password reset link sent to your email address.'
            );
        }

        return $this->errorResponse(
            'Unable to send reset link. Please try again.',
            null,
            400
        );
    }

    public function reset(ResetPasswordRequest $request)
    {
        $validated = $request->validated();

        $status = Password::reset(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'token' => $validated['token'],
            ],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->successResponse(
                null,
                'Password reset successfully. Please login with your new password.'
            );
        }

        return $this->errorResponse(
            'Invalid or expired reset token.',
            null,
            400
        );
    }

    public function verifyToken(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return $this->errorResponse(
                'No reset request found for this email. Please request a new reset link.',
                null,
                400
            );
        }

        if (!Hash::check($request->token, $record->token)) {
            return $this->errorResponse(
                'Invalid reset token. Please request a new reset link.',
                null,
                400
            );
        }

        // ✅ FIX: Parse string to Carbon
        $createdAt = Carbon::parse($record->created_at);

        $expires = config('auth.passwords.users.expire', 60);
        if ($createdAt->addMinutes($expires)->isPast()) {
            return $this->errorResponse(
                'Reset token has expired. Please request a new reset link.',
                null,
                400
            );
        }

        return $this->successResponse(
            [
                'email' => $request->email,
                'token' => $request->token,
            ],
            'Reset token is valid.'
        );
    }
}
