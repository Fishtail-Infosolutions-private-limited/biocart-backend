<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    use ApiResponse;

    /**
     * Get the authenticated user's profile.
     */
    public function show(Request $request)
    {
        $user = $request->user()->load('profile');

        return $this->successResponse(
            ['user' => new UserResource($user)],
            'Profile retrieved successfully.'
        );
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated) {
            // Update user table fields
            $userData = array_intersect_key($validated, array_flip(['name', 'username', 'avatar']));
            if (!empty($userData)) {
                $user->update($userData);
            }

            // Update profile table fields
            $profileData = array_intersect_key($validated, array_flip(['bio', 'category', 'contact_email', 'social_links', 'cover_image']));
            if (!empty($profileData)) {
                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $profileData
                );
            }
        });

        $user->refresh()->load('profile');

        return $this->successResponse(
            ['user' => new UserResource($user)],
            'Profile updated successfully.'
        );
    }
}
