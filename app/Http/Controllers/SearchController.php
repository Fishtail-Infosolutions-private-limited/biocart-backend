<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    use ApiResponse;

    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $type = $request->input('type', 'all');
        $limit = $request->input('limit', 10);
        $perPage = $request->input('per_page', 20);
        $sort = $request->input('sort', 'relevance');

        $response = [
            'influencers' => [],
            'categories'  => [],
            'products'    => [],
            'filters'     => $request->only(['q', 'type', 'category_id', 'featured', 'trending', 'min_price', 'max_price', 'sort']),
        ];

        // --- 1. Influencers (case‑insensitive) ---
        if (in_array($type, ['all', 'influencer'])) {
            $influencerQuery = User::with('roles')
                ->role('influencer')
                ->where('is_active', true)
                ->when(!empty($query), function ($q) use ($query) {
                    return $q->where(function ($sub) use ($query) {
                        $sub->where('name', 'ILIKE', "%{$query}%")
                            ->orWhere('username', 'ILIKE', "%{$query}%")
                            ->orWhereHas('profile', function ($profile) use ($query) {
                                $profile->where('bio', 'ILIKE', "%{$query}%");
                            });
                    });
                });

            if ($type === 'influencer') {
                // ✅ Paginate for influencer-only search
                $influencers = $influencerQuery->orderBy('name')->paginate($perPage);
                $response['influencers'] = UserResource::collection($influencers);
                $response['influencer_meta'] = [
                    'total' => $influencers->total(),
                    'per_page' => $influencers->perPage(),
                    'current_page' => $influencers->currentPage(),
                    'last_page' => $influencers->lastPage(),
                    'from' => $influencers->firstItem(),
                    'to' => $influencers->lastItem(),
                ];
            } else {
                // ✅ Limit for dropdown/autocomplete (all mode)
                $influencers = $influencerQuery->limit($limit)->get(['id', 'name', 'username', 'avatar']);
                $response['influencers'] = UserResource::collection($influencers);
            }
        }

        // --- 2. Categories (case‑insensitive) ---
        if (in_array($type, ['all', 'category'])) {
            $categoryQuery = Category::where('is_active', true)
                ->when(!empty($query), function ($q) use ($query) {
                    return $q->where('name', 'ILIKE', "%{$query}%")
                        ->orWhere('slug', 'ILIKE', "%{$query}%");
                })
                ->limit($limit)
                ->get(['id', 'name', 'slug', 'icon']);

            $response['categories'] = $categoryQuery;
        }

        // --- 3. Products (case‑insensitive) ---
        if (in_array($type, ['all', 'product'])) {
            $productQuery = Product::with(['category', 'influencer'])
                ->where('is_active', true);

            if (!empty($query)) {
                $productQuery->where(function ($q) use ($query) {
                    $q->where('title', 'ILIKE', "%{$query}%")
                        ->orWhere('short_description', 'ILIKE', "%{$query}%")
                        ->orWhere('full_description', 'ILIKE', "%{$query}%")
                        ->orWhere('review', 'ILIKE', "%{$query}%");
                });
            }

            // --- Filters ---
            if ($request->has('category_id')) {
                $productQuery->where('category_id', $request->category_id);
            }
            if ($request->has('featured')) {
                $productQuery->where('is_featured', filter_var($request->featured, FILTER_VALIDATE_BOOLEAN));
            }
            if ($request->has('trending')) {
                $productQuery->where('is_trending', filter_var($request->trending, FILTER_VALIDATE_BOOLEAN));
            }
            if ($request->has('min_price')) {
                $productQuery->where('price', '>=', $request->min_price);
            }
            if ($request->has('max_price')) {
                $productQuery->where('price', '<=', $request->max_price);
            }

            // --- Sorting ---
            switch ($sort) {
                case 'trending':
                    $productQuery->withCount('clicks')->orderBy('clicks_count', 'desc');
                    break;
                case 'featured':
                    $productQuery->orderBy('is_featured', 'desc');
                    break;
                case 'price_asc':
                    $productQuery->orderByRaw('COALESCE(discount_price, price) ASC');
                    break;
                case 'price_desc':
                    $productQuery->orderByRaw('COALESCE(discount_price, price) DESC');
                    break;
                case 'relevance':
                default:
                    if (!empty($query)) {
                        $productQuery->orderByRaw("
                            CASE 
                                WHEN title ILIKE ? THEN 1
                                WHEN short_description ILIKE ? THEN 2
                                WHEN full_description ILIKE ? THEN 3
                                ELSE 4
                            END ASC
                        ", ["%{$query}%", "%{$query}%", "%{$query}%"]);
                    }
                    $productQuery->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
                    break;
            }

            // Paginate or limit
            if ($type === 'product' || ($type === 'all' && empty($query))) {
                $products = ProductResource::collection($productQuery->paginate($perPage));
                $response['meta'] = [
                    'product_total'        => $products->total(),
                    'product_per_page'     => $products->perPage(),
                    'product_current_page' => $products->currentPage(),
                    'product_last_page'    => $products->lastPage(),
                ];
            } else {
                $productQuery->limit($limit);
                $products = ProductResource::collection($productQuery->get());
            }
            $response['products'] = $products;
        }

        return $this->successResponse($response, 'Search results retrieved successfully.');
    }
}