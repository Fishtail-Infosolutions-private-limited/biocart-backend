<?php
// app/Http/Controllers/HomepageController.php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    use ApiResponse;

    /**
     * Get homepage data (public).
     */
    public function index()
    {
        // Active banners
        $banners = Banner::active()
            ->orderBy('display_order')
            ->get();

        // Top influencers (by clicks in last 30 days)
        $topInfluencers = User::withCount(['clicks' => function ($query) {
            $query->where('created_at', '>=', now()->subDays(30));
        }])
            ->role('influencer')
            ->where('is_active', true)
            ->orderBy('clicks_count', 'desc')
            ->limit(6)
            ->get(['id', 'name', 'username', 'avatar']);

        // Trending products (most clicks in last 30 days)
        $trendingProducts = Product::withCount(['clicks' => function ($query) {
            $query->where('created_at', '>=', now()->subDays(30));
        }])
            ->where('is_active', true)
            ->orderBy('clicks_count', 'desc')
            ->limit(8)
            ->get(['id', 'title', 'price', 'images']);

        // Featured products
        $featuredProducts = Product::with(['category'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('display_order')
            ->limit(6)
            ->get(['id', 'title', 'price', 'images', 'category_id']);

        // Categories
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return $this->successResponse([
            'banners' => $banners,
            'top_influencers' => $topInfluencers,
            'trending_products' => $trendingProducts,
            'featured_products' => $featuredProducts,
            'categories' => $categories,
        ], 'Homepage data retrieved successfully.');
    }
}
