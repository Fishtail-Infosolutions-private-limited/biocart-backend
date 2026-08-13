<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomepageController extends Controller
{
    use ApiResponse;

    /**
     * Get homepage data (public) with caching.
     * Store plain arrays, not Eloquent Collections.
     */
    public function index()
    {
        // Cache for 5 minutes (300 seconds)
        $data = Cache::remember('homepage_data', 300, function () {

            $banners = Banner::active()
                ->orderBy('display_order')
                ->get(['id', 'title', 'image_url', 'link_url', 'display_order'])
                ->toArray(); // ← Convert to array

            $topInfluencers = User::withCount(['clicks' => function ($query) {
                $query->where('created_at', '>=', now()->subDays(30));
            }])
                ->role('influencer')
                ->where('is_active', true)
                ->orderBy('clicks_count', 'desc')
                ->limit(5)
                ->get(['id', 'name', 'username', 'avatar'])
                ->toArray(); // ← Convert to array

            $trendingProducts = Product::withCount(['clicks' => function ($query) {
                $query->where('created_at', '>=', now()->subDays(30));
            }])
                ->where('is_active', true)
                ->orderBy('clicks_count', 'desc')
                ->limit(4)
                ->get(['id', 'title', 'price', 'images'])
                ->toArray(); // ← Convert to array

            $featuredProducts = Product::with(['category' => function ($query) {
                $query->select('id', 'name', 'slug');
            }])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->orderBy('display_order')
                ->limit(4)
                ->get(['id', 'title', 'price', 'images', 'category_id'])
                ->toArray(); // ← Convert to array

            $categories = Category::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'slug'])
                ->toArray(); // ← Convert to array

            return [
                'banners'           => $banners,
                'top_influencers'   => $topInfluencers,
                'trending_products' => $trendingProducts,
                'featured_products' => $featuredProducts,
                'categories'        => $categories,
            ];
        });

        return $this->successResponse($data, 'Homepage data retrieved successfully.');
    }
}