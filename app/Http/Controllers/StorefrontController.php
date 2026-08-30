<?php

namespace App\Http\Controllers;

use App\Http\Resources\InfluencerStorefrontResource;
use App\Http\Resources\ProductCardResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    use ApiResponse;

    /**
     * Get influencer profile + collections.
     */
    public function profile($username)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        return $this->successResponse(
            new InfluencerStorefrontResource($user),
            'Influencer profile retrieved successfully.'
        );
    }

    /**
     * Get featured products (max 6) with influencer profile.
     */
    public function featured($username)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        $products = $user->products()
            ->active()
            ->featured()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return $this->successResponse([
            'influencer' => new UserResource($user),
            'products'   => ProductCardResource::collection($products),
        ], 'Featured products retrieved successfully.');
    }

    /**
     * Get trending products (max 6) with influencer profile.
     */
    public function trending($username)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        $products = $user->products()
            ->active()
            ->trending()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return $this->successResponse([
            'influencer' => new UserResource($user),
            'products'   => ProductCardResource::collection($products),
        ], 'Trending products retrieved successfully.');
    }

    /**
     * Get all products (paginated, 8 per page) with influencer profile.
     */
    public function products($username, Request $request)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        $products = $user->products()
            ->active()
            ->orderBy('display_order', 'asc')
            ->paginate($request->per_page ?? 8);

        return $this->successResponse([
            'influencer' => new UserResource($user),
            'products'   => ProductCardResource::collection($products),
        ], 'Products retrieved successfully.');
    }

    /**
     * Helper: fetch influencer user with profile.
     */
    private function getUser($username)
    {
        return User::with('profile')
            ->where('username', $username)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'influencer');
            })
            ->first();
    }
}
