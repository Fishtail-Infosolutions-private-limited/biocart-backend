<?php
// app/Http/Controllers/AnalyticsController.php

namespace App\Http\Controllers;

use App\Models\Click;
use App\Models\Product;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    use ApiResponse;

    /**
     * Get overall analytics for the authenticated influencer.
     */
    public function index(Request $request)
    {
        $influencerId = auth()->id();

        // Date range filter (default: last 30 days)
        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        // Total clicks
        $totalClicks = Click::where('influencer_id', $influencerId)
            ->where('created_at', '>=', $startDate)
            ->count();

        // Unique visitors (by IP)
        $uniqueVisitors = Click::where('influencer_id', $influencerId)
            ->where('created_at', '>=', $startDate)
            ->distinct('ip_address')
            ->count('ip_address');

        // Click-through rate (CTR) - total products / total clicks
        $totalProducts = Product::where('influencer_id', $influencerId)
            ->where('is_active', true)
            ->count();

        $ctr = $totalProducts > 0 ? round(($totalClicks / $totalProducts) * 100, 2) : 0;

        // Average clicks per day
        $avgClicksPerDay = $days > 0 ? round($totalClicks / $days, 2) : 0;

        // Total clicks per affiliate link (store performance summary)
        $storePerformance = Click::where('clicks.influencer_id', $influencerId)
            ->where('clicks.created_at', '>=', $startDate)
            ->join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
            ->select('affiliate_links.store_name', DB::raw('count(*) as total_clicks'))
            ->groupBy('affiliate_links.store_name')
            ->orderBy('total_clicks', 'desc')
            ->get();

        return $this->successResponse([
            'total_clicks' => $totalClicks,
            'unique_visitors' => $uniqueVisitors,
            'click_through_rate' => $ctr . '%',
            'average_clicks_per_day' => $avgClicksPerDay,
            'store_performance' => $storePerformance,
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => Carbon::now()->toDateString(),
                'days' => $days,
            ],
        ], 'Analytics retrieved successfully.');
    }

    /**
     * Get product-wise analytics (most clicked products).
     */
    public function productAnalytics(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $products = Click::where('clicks.influencer_id', $influencerId)
            ->where('clicks.created_at', '>=', $startDate)
            ->join('products', 'clicks.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.title',
                'products.slug',
                'products.price',
                'products.images', // ✅ No aggregation needed – functional dependency
                DB::raw('count(*) as total_clicks')
            )
            ->groupBy('products.id') // ✅ Group only by primary key
            ->orderBy('total_clicks', 'desc')
            ->limit($request->limit ?? 10)
            ->get();

        return $this->successResponse($products, 'Product analytics retrieved successfully.');
    }

    /**
     * Get daily clicks for chart (last X days).
     */
    public function dailyAnalytics(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $dailyClicks = Click::where('influencer_id', $influencerId)
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total_clicks')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $this->successResponse($dailyClicks, 'Daily analytics retrieved successfully.');
    }

    /**
     * Get store performance (Amazon vs Walmart vs Daraz).
     */
    public function storeAnalytics(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $storePerformance = Click::where('clicks.influencer_id', $influencerId)
            ->where('clicks.created_at', '>=', $startDate)
            ->join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
            ->select(
                'affiliate_links.store_name',
                DB::raw('count(*) as total_clicks'),
                DB::raw('count(DISTINCT clicks.ip_address) as unique_visitors')
            )
            ->groupBy('affiliate_links.store_name')
            ->orderBy('total_clicks', 'desc')
            ->get();

        return $this->successResponse($storePerformance, 'Store analytics retrieved successfully.');
    }

    /**
     * Get top performing products (featured).
     */
    public function topProducts(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $topProducts = Product::where('products.influencer_id', $influencerId)
            ->where('is_active', true)
            ->withCount(['clicks' => function ($query) use ($startDate) {
                $query->where('created_at', '>=', $startDate);
            }])
            ->orderBy('clicks_count', 'desc')
            ->limit($request->limit ?? 5)
            ->get(['id', 'title', 'price', 'images']);

        return $this->successResponse($topProducts, 'Top products retrieved successfully.');
    }

    /**
     * Get clicks by country.
     */
    public function countryAnalytics(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $countries = Click::where('influencer_id', $influencerId)
            ->where('created_at', '>=', $startDate)
            ->select('country', DB::raw('count(*) as total_clicks'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderBy('total_clicks', 'desc')
            ->get();

        return $this->successResponse($countries, 'Country analytics retrieved successfully.');
    }

    /**
     * Get clicks by device/browser.
     */
    public function deviceAnalytics(Request $request)
    {
        $influencerId = auth()->id();

        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $devices = Click::where('influencer_id', $influencerId)
            ->where('created_at', '>=', $startDate)
            ->select('device', 'browser', 'os', 'platform', DB::raw('count(*) as total_clicks'))
            ->groupBy('device', 'browser', 'os', 'platform')
            ->orderBy('total_clicks', 'desc')
            ->get();

        return $this->successResponse($devices, 'Device analytics retrieved successfully.');
    }
}
