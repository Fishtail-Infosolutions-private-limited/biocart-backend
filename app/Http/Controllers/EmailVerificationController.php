<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Hash;

class EmailVerificationController extends Controller
{
    public function verify(Request $request, $id, $hash)
    {
        $frontendUrl = env('APP_FRONTEND_URL', 'http://localhost:3000');
        $user = User::find($id);

        if (!$user) {
            return redirect($frontendUrl . '/email/verify/' . $id . '/' . $hash . '?status=error&message=' . urlencode('User not found.'));
        }

        // Verify the hash matches the user's email
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect($frontendUrl . '/email/verify/' . $id . '/' . $hash . '?status=error&message=' . urlencode('Invalid verification link.'));
        }

        if ($request->has('expires') && now()->timestamp > (int) $request->expires) {
            return redirect($frontendUrl . '/email/verify/' . $id . '/' . $hash . '?status=expired&message=' . urlencode('Verification link has expired. Please request a new one.'));
        }

        if ($user->hasVerifiedEmail()) {
            return redirect($frontendUrl . '/email/verify/' . $id . '/' . $hash . '?status=already_verified&message=' . urlencode('Email already verified.'));
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect($frontendUrl . '/email/verify/' . $id . '/' . $hash . '?status=success&message=' . urlencode('Email verified successfully.'));
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified.',
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification email sent successfully.',
        ]);
    }
    public function resendByEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified. Please login.',
            ], 400);
        }
        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification email sent successfully. Please check your inbox.',
        ]);
    }
}
