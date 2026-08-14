<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AffiliateLinkResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\AffiliateLink;
use App\Models\Click;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    use ApiResponse;

    /**
     * Dashboard overview stats.
     */
    public function dashboard(Request $request)
    {
        $startDate = $request->has('days')
            ? Carbon::now()->subDays($request->days)
            : Carbon::now()->subDays(30);

        // User counts
        $totalUsers = User::count();
        $totalInfluencers = User::role('influencer')->count();
        $totalAdmins = User::role('admin')->count();

        // Product counts
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $featuredProducts = Product::where('is_featured', true)->count();

        // Click stats
        $totalClicks = Click::count();
        $recentClicks = Click::where('created_at', '>=', $startDate)->count();
        $uniqueVisitors = Click::where('created_at', '>=', $startDate)
            ->distinct('ip_address')
            ->count('ip_address');

        // Recent registrations
        $recentRegistrations = User::where('created_at', '>=', $startDate)->count();

        // Top influencers (by clicks)
        $topInfluencers = User::withCount(['clicks'])
            ->role('influencer')
            ->orderBy('clicks_count', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'username', 'avatar']);

        // Top products
        $topProducts = Product::withCount('clicks')
            ->orderBy('clicks_count', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'price', 'images']);

        // Recent activity (latest clicks)
        $recentActivity = Click::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return $this->successResponse([
            'overview' => [
                'total_users' => $totalUsers,
                'total_influencers' => $totalInfluencers,
                'total_admins' => $totalAdmins,
                'total_products' => $totalProducts,
                'active_products' => $activeProducts,
                'featured_products' => $featuredProducts,
                'total_clicks' => $totalClicks,
                'recent_clicks' => $recentClicks,
                'unique_visitors' => $uniqueVisitors,
                'recent_registrations' => $recentRegistrations,
            ],
            'top_influencers' => $topInfluencers,
            'top_products' => $topProducts,
            'recent_activity' => $recentActivity,
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => Carbon::now()->toDateString(),
                'days' => $startDate->diffInDays(Carbon::now()),
            ],
        ], 'Admin dashboard retrieved successfully.');
    }

    /**
     * Get all users with roles and status.
     */
    public function users(Request $request)
    {
        $users = User::with(['profile', 'roles'])
            ->when($request->search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%");
            })
            ->when($request->role, function ($query, $role) {
                return $query->role($role);
            })
            ->when($request->is_active !== null, function ($query) use ($request) {
                return $query->where('is_active', $request->is_active);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return $this->successResponse(
            UserResource::collection($users),
            'Users retrieved successfully.'
        );
    }

    /**
     * Get a specific user.
     */
    public function showUser(User $user)
    {
        $user->load(['profile', 'roles', 'products']);
        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully.'
        );
    }

    /**
     * Create a new influencer (Admin only).
     * Email is auto-verified even if it's a real email.
     */
    public function createInfluencer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'nullable|string|min:8',
            'bio' => 'nullable|string',
            'category' => 'nullable|string',
            'social_links' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $user = DB::transaction(function () use ($validated) {
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password'] ?? 'password123'),
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Assign influencer role
            $role = Role::findByName('influencer', 'web');
            $user->assignRole($role);

            // ✅ AUTO-VERIFY EMAIL (even if it's a fake email)
            $user->markEmailAsVerified();

            // Create profile
            $user->profile()->create([
                'bio' => $validated['bio'] ?? null,
                'category' => $validated['category'] ?? null,
                'social_links' => $validated['social_links'] ?? [],
            ]);

            return $user;
        });

        return $this->successResponse(
            new UserResource($user->load('profile')),
            'Influencer created successfully. Email is auto-verified.',
            201
        );
    }

    /**
     * Suspend or activate a user.
     */
    public function suspendUser(Request $request, User $user)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        // Prevent admin from suspending themselves
        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot suspend your own account.', null, 403);
        }

        // Prevent suspending other admins
        if ($user->hasRole('admin') && $request->is_active === false) {
            return $this->errorResponse('Cannot suspend another admin.', null, 403);
        }

        $user->is_active = $request->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'suspended';

        return $this->successResponse(
            new UserResource($user),
            "User {$status} successfully."
        );
    }

    /**
     * Delete a user (Admin only).
     */
    public function deleteUser(User $user)
    {
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot delete your own account.', null, 403);
        }

        // Prevent deleting other admins
        if ($user->hasRole('admin')) {
            return $this->errorResponse('Cannot delete another admin.', null, 403);
        }

        $user->delete();

        return $this->successResponse(null, 'User deleted successfully.');
    }

    /**
     * Update user role (Admin only).
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,influencer',
        ]);

        // Prevent changing role of the current admin
        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot change your own role.', null, 403);
        }

        // Remove all existing roles and assign new one
        $user->syncRoles([$request->role]);

        return $this->successResponse(
            new UserResource($user->load('roles')),
            "User role updated to {$request->role} successfully."
        );
    }

    /**
     * Get all products (including hidden).
     */
    public function products(Request $request)
    {
        $products = Product::with(['category', 'influencer'])
            ->when($request->search, function ($query, $search) {
                return $query->where('title', 'LIKE', "%{$search}%");
            })
            ->when($request->is_active !== null, function ($query) use ($request) {
                return $query->where('is_active', $request->is_active);
            })
            ->when($request->influencer_id, function ($query, $influencerId) {
                return $query->where('influencer_id', $influencerId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return $this->successResponse(
            ProductResource::collection($products),
            'Products retrieved successfully.'
        );
    }

    /**
     * Admin delete any product.
     */
    public function deleteProduct(Product $product)
    {
        $product->delete();

        return $this->successResponse(null, 'Product deleted successfully.');
    }

    /**
     * Platform-wide analytics.
     */
    public function analytics(Request $request)
    {
        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        // User statistics
        $totalUsers = User::count();
        $totalInfluencers = User::role('influencer')->count();
        $totalAdmins = User::role('admin')->count();
        $newUsers = User::where('created_at', '>=', $startDate)->count();

        // Product statistics
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $featuredProducts = Product::where('is_featured', true)->count();
        $newProducts = Product::where('created_at', '>=', $startDate)->count();

        // Click statistics
        $totalClicks = Click::count();
        $recentClicks = Click::where('created_at', '>=', $startDate)->count();
        $uniqueVisitors = Click::where('created_at', '>=', $startDate)
            ->distinct('ip_address')
            ->count('ip_address');

        // Daily average clicks
        $avgDailyClicks = $days > 0 ? round($recentClicks / $days, 2) : 0;

        // Click-through rate (total clicks / total active products)
        $ctr = $activeProducts > 0 ? round(($totalClicks / $activeProducts) * 100, 2) : 0;

        // Top stores
        $topStores = Click::join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
            ->select('affiliate_links.store_name', DB::raw('count(*) as total_clicks'))
            ->groupBy('affiliate_links.store_name')
            ->orderBy('total_clicks', 'desc')
            ->limit(5)
            ->get();

        // Growth trends (daily registrations and clicks)
        $dailyTrends = DB::table('users')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw("'registration' as type"), DB::raw('count(*) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->union(
                DB::table('clicks')
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw("'click' as type"), DB::raw('count(*) as count'))
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('date')
            )
            ->orderBy('date', 'asc')
            ->get();

        // Country distribution (top 10 countries)
        $topCountries = Click::where('created_at', '>=', $startDate)
            ->select('country', DB::raw('count(*) as total_clicks'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderBy('total_clicks', 'desc')
            ->limit(10)
            ->get();

        return $this->successResponse([
            'users' => [
                'total' => $totalUsers,
                'influencers' => $totalInfluencers,
                'admins' => $totalAdmins,
                'new_in_last_days' => $newUsers,
            ],
            'products' => [
                'total' => $totalProducts,
                'active' => $activeProducts,
                'featured' => $featuredProducts,
                'new_in_last_days' => $newProducts,
            ],
            'clicks' => [
                'total' => $totalClicks,
                'recent' => $recentClicks,
                'unique_visitors' => $uniqueVisitors,
                'average_daily' => $avgDailyClicks,
                'click_through_rate' => $ctr . '%',
            ],
            'top_stores' => $topStores,
            'top_countries' => $topCountries,
            'daily_trends' => $dailyTrends,
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => Carbon::now()->toDateString(),
                'days' => $days,
            ],
        ], 'Admin analytics retrieved successfully.');
    }

    /**
     * Get activity logs (Admin only).
     */
    public function activityLogs(Request $request)
    {
        $days = $request->days ?? 7;
        $startDate = Carbon::now()->subDays($days);

        // Daily user registrations
        $registrations = User::where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Daily clicks
        $dailyClicks = Click::where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Daily products added
        $newProducts = Product::where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return $this->successResponse([
            'registrations' => $registrations,
            'daily_clicks' => $dailyClicks,
            'new_products' => $newProducts,
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => Carbon::now()->toDateString(),
                'days' => $days,
            ],
        ], 'Activity logs retrieved successfully.');
    }
    public function influencerProducts(Request $request, User $user)
    {
        $query = Product::with(['category'])
            ->where('influencer_id', $user->id);

        // Apply filters
        if ($request->has('search')) {
            $query->where('title', 'ILIKE', "%{$request->search}%");
        }
        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }
        if ($request->has('is_featured')) {
            $query->where('is_featured', filter_var($request->is_featured, FILTER_VALIDATE_BOOLEAN));
        }
        if ($request->has('is_trending')) {
            $query->where('is_trending', filter_var($request->is_trending, FILTER_VALIDATE_BOOLEAN));
        }

        $products = $query->orderBy('display_order', 'asc')->paginate($request->per_page ?? 20);

        return $this->successResponse(
            ProductResource::collection($products),
            'Products retrieved successfully.'
        );
    }

    /**
     * Get all collections of a specific influencer (admin).
     */
    public function influencerCollections(User $user)
    {
        $collections = Collection::where('influencer_id', $user->id)
            ->orderBy('display_order')
            ->get();

        return $this->successResponse(
            CollectionResource::collection($collections),
            'Collections retrieved successfully.'
        );
    }

    /**
     * Get affiliate links of any product (admin).
     */
    public function productAffiliateLinks(Product $product)
    {
        $links = $product->affiliateLinks;

        return $this->successResponse(
            AffiliateLinkResource::collection($links),
            'Affiliate links retrieved successfully.'
        );
    }

    /**
     * Admin update any product (full control).
     */
    public function adminUpdateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'review' => 'nullable|string',
            'images' => 'nullable|array|max:10',
            'images.*' => 'nullable|url',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'coupon_code' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $product->update($validated);

        return $this->successResponse(
            new ProductResource($product->load('category')),
            'Product updated successfully.'
        );
    }

    /**
     * Admin delete any product.
     */
    public function adminDeleteProduct(Product $product)
    {
        $product->delete();

        return $this->successResponse(null, 'Product deleted successfully.');
    }

    /**
     * Admin toggle featured for any product.
     */
    public function adminToggleFeatured(Product $product)
    {
        $product->is_featured = !$product->is_featured;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_featured ? 'Product marked as featured.' : 'Product unmarked as featured.'
        );
    }

    /**
     * Admin toggle trending for any product.
     */
    public function adminToggleTrending(Product $product)
    {
        $product->is_trending = !$product->is_trending;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_trending ? 'Product marked as trending.' : 'Product unmarked as trending.'
        );
    }

    /**
     * Admin toggle active for any product.
     */
    public function adminToggleActive(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_active ? 'Product activated.' : 'Product hidden.'
        );
    }

    /**
     * Admin create product for an influencer.
     */
    public function adminCreateProduct(Request $request, User $user)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'review' => 'nullable|string',
            'images' => 'nullable|array|max:10',
            'images.*' => 'nullable|url',
            'price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'coupon_code' => 'nullable|string|max:50',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $maxOrder = Product::where('influencer_id', $user->id)->max('display_order') ?? 0;

        $product = Product::create([
            ...$validated,
            'influencer_id' => $user->id,
            'display_order' => $maxOrder + 1,
        ]);

        return $this->successResponse(
            new ProductResource($product->load('category')),
            'Product created successfully.',
            201
        );
    }

    /**
     * Admin update affiliate link.
     */
    public function adminUpdateAffiliateLink(Request $request, AffiliateLink $affiliateLink)
    {
        $validated = $request->validate([
            'store_name' => 'sometimes|string|max:255',
            'store_logo' => 'nullable|string|url',
            'affiliate_url' => 'sometimes|string|url',
            'is_primary' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_primary'])) {
            $affiliateLink->product->affiliateLinks()
                ->where('id', '!=', $affiliateLink->id)
                ->update(['is_primary' => false]);
        }

        $affiliateLink->update($validated);

        return $this->successResponse(
            new AffiliateLinkResource($affiliateLink),
            'Affiliate link updated successfully.'
        );
    }

    /**
     * Admin delete affiliate link.
     */
    public function adminDeleteAffiliateLink(AffiliateLink $affiliateLink)
    {
        $affiliateLink->delete();

        return $this->successResponse(null, 'Affiliate link deleted successfully.');
    }
}
