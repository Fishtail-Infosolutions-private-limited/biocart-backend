<?php

namespace App\Http\Controllers;

use App\Http\Resources\InfluencerStorefrontResource;
use App\Http\Resources\ProductCardResource;
use App\Http\Resources\ProductPaginatedResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    use ApiResponse;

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
            ->with('category:id,name')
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
            ->with('category:id,name')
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
     * Get all products (paginated) with influencer profile.
     */
    public function profile($username, Request $request)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        $products = $user->products()
            ->with('category:id,name')
            ->active()
            ->orderBy('display_order', 'asc')
            ->paginate($request->per_page ?? 10);

        return $this->successResponse([
            'influencer' => new UserResource($user),
            'products'   => new ProductPaginatedResource($products),
        ], 'Products retrieved successfully.');
    }

    /**
     * Search products of an influencer by keyword.
     */
    public function search($username, Request $request)
    {
        $user = $this->getUser($username);
        if (!$user) {
            return $this->errorResponse('Influencer not found.', null, 404);
        }

        $query = $request->input('q', '');

        $productQuery = $user->products()
            ->active()
            ->with('category');

        if (!empty($query)) {
            $productQuery->where(function ($q) use ($query) {
                $q->where('title', 'ILIKE', "%{$query}%")
                    ->orWhere('short_description', 'ILIKE', "%{$query}%")
                    ->orWhere('full_description', 'ILIKE', "%{$query}%")
                    ->orWhere('review', 'ILIKE', "%{$query}%");
            });
        }

        $products = $productQuery
            ->orderBy('display_order', 'asc')
            ->paginate($request->per_page ?? 10);

        return $this->successResponse([
            'influencer' => new UserResource($user),
            'products'   => new ProductPaginatedResource($products),
        ], 'Search results retrieved successfully.');
    }

    /**
     * Helper: fetch influencer user with profile.
     */
    private function getUser($username)
    {
        return User::with(['profile', 'roles'])
            ->where('username', $username)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'influencer');
            })
            ->first();
    }
}
