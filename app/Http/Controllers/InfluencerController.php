<?php
namespace App\Http\Controllers;

use App\Http\Resources\InfluencerStorefrontResource;
use App\Models\User;
use App\Traits\ApiResponse;

class InfluencerController extends Controller
{
    use ApiResponse;

    /**
     * Get the public storefront data for an influencer by username.
     */
    public function show($username)
    {
        // Find the user by username, ensure they have the 'influencer' role
        $user = User::with(['profile', 'products', 'collections'])
            ->where('username', $username)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'influencer');
            })
            ->first();

        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        return $this->successResponse(
            new InfluencerStorefrontResource($user),
            'Influencer storefront retrieved successfully.'
        );
    }
}
