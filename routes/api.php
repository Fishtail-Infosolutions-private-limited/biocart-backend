<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// gooogle auth 
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect']);
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback']);

// email verification
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::post('/email/resend-by-email', [EmailVerificationController::class, 'resendByEmail'])
    ->middleware('throttle:6,1'); 

Route::post('/email/resend', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth:sanctum', 'throttle:6,1']);


// authenticated routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::patch('/profile', [ProfileController::class, 'update']);
});

// protected routes authenticated and verified
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/influencer/dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Influencer Dashboard',
            'user' => auth()->user(),
        ]);
    })->middleware('role:influencer');

    Route::get('/admin/dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Admin Dashboard',
            'user' => auth()->user(),
        ]);
    })->middleware('role:admin');
});