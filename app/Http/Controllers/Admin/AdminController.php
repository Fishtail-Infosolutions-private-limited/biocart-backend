<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AffiliateLinkResource;
use App\Http\Resources\CollectionResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\AffiliateLink;
use App\Models\Click;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    use ApiResponse;

    // ==========================================
    // DASHBOARD
    // ==========================================

    public function dashboard(Request $request)
    {
        $startDate = $request->has('days')
            ? Carbon::now()->subDays($request->days)
            : Carbon::now()->subDays(30);

        $totalUsers = User::count();
        $totalInfluencers = User::role('influencer')->count();
        $totalAdmins = User::role('admin')->count();

        $productStats = Product::selectRaw(
            'COUNT(*) as total, SUM(CASE WHEN is_active THEN 1 ELSE 0 END) as active, SUM(CASE WHEN is_featured THEN 1 ELSE 0 END) as featured'
        )->first();
        $totalProducts = (int) ($productStats->total ?? 0);
        $activeProducts = (int) ($productStats->active ?? 0);
        $featuredProducts = (int) ($productStats->featured ?? 0);

        $clickStats = Click::selectRaw(
            'COUNT(*) as total, SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as recent, COUNT(DISTINCT CASE WHEN created_at >= ? THEN ip_address END) as unique_visitors',
            [$startDate, $startDate]
        )->first();
        $totalClicks = (int) ($clickStats->total ?? 0);
        $recentClicks = (int) ($clickStats->recent ?? 0);
        $uniqueVisitors = (int) ($clickStats->unique_visitors ?? 0);

        $recentRegistrations = User::where('created_at', '>=', $startDate)->count();

        $topInfluencers = User::withCount(['clicks'])
            ->role('influencer')
            ->orderBy('clicks_count', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'username', 'avatar']);

        $topProducts = Product::withCount('clicks')
            ->orderBy('clicks_count', 'desc')
            ->limit(5)
            ->get(['id', 'title', 'price', 'images']);

        $recentActivity = Click::with(['influencer', 'product'])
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

    // ==========================================
    // USER MANAGEMENT
    // ==========================================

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

    public function showUser(User $user)
    {
        $user->load(['profile', 'roles', 'products']);
        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully.'
        );
    }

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
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password'] ?? 'password123'),
                'is_active' => $validated['is_active'] ?? true,
            ]);

            $role = Role::findByName('influencer', 'web');
            $user->assignRole($role);

            $user->markEmailAsVerified();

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

    public function suspendUser(Request $request, User $user)
    {
        $request->validate(['is_active' => 'required|boolean']);

        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot suspend your own account.', null, 403);
        }
        if ($user->hasRole('admin') && $request->is_active === false) {
            return $this->errorResponse('Cannot suspend another admin.', null, 403);
        }

        $user->is_active = $request->is_active;
        $user->save();

        return $this->successResponse(
            new UserResource($user),
            "User " . ($user->is_active ? 'activated' : 'suspended') . " successfully."
        );
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot delete your own account.', null, 403);
        }
        if ($user->hasRole('admin')) {
            return $this->errorResponse('Cannot delete another admin.', null, 403);
        }

        $user->delete();
        return $this->successResponse(null, 'User deleted successfully.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,influencer']);

        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot change your own role.', null, 403);
        }

        $user->syncRoles([$request->role]);
        return $this->successResponse(
            new UserResource($user->load('roles')),
            "User role updated to {$request->role} successfully."
        );
    }

    // ==========================================
    // PRODUCT MANAGEMENT (Admin)
    // ==========================================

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

    public function deleteProduct(Product $product)
    {
        $product->delete();
        Cache::forget('homepage_data');
        return $this->successResponse(null, 'Product deleted successfully.');
    }

    public function bulkDeleteProducts(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $deletedCount = Product::whereIn('id', $validated['ids'])->delete();
        Cache::forget('homepage_data');

        return $this->successResponse(
            ['deleted_count' => $deletedCount],
            "{$deletedCount} product(s) deleted successfully."
        );
    }

    public function deleteAllProducts(Request $request)
    {
        $validated = $request->validate([
            'influencer_id' => 'nullable|integer|exists:users,id',
        ]);

        $query = Product::query();
        if (!empty($validated['influencer_id'])) {
            $query->where('influencer_id', $validated['influencer_id']);
        }

        $deletedCount = $query->delete();
        Cache::forget('homepage_data');

        return $this->successResponse(
            ['deleted_count' => $deletedCount],
            "{$deletedCount} product(s) deleted successfully."
        );
    }

    // ==========================================
    // INFLUENCER CONTENT VIEW (Admin)
    // ==========================================

    public function influencerProducts(Request $request, User $user)
    {
        $query = Product::with(['category'])
            ->where('influencer_id', $user->id);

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

    // ==========================================
    // ADMIN PRODUCT ACTIONS (Full Control)
    // ==========================================

    public function adminCreateProduct(Request $request, User $user)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'review' => 'nullable|string',
            'images' => 'nullable|array|max:10',
            'images.*' => 'nullable|string|max:255',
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

    public function adminUpdateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'review' => 'nullable|string',
            'images' => 'nullable|array|max:10',
            'images.*' => 'nullable|string|max:255',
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

    public function adminDeleteProduct(Product $product)
    {
        $product->delete();
        return $this->successResponse(null, 'Product deleted successfully.');
    }

    public function adminToggleFeatured(Product $product)
    {
        $product->is_featured = !$product->is_featured;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_featured ? 'Product marked as featured.' : 'Product unmarked as featured.'
        );
    }

    public function adminToggleTrending(Product $product)
    {
        $product->is_trending = !$product->is_trending;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_trending ? 'Product marked as trending.' : 'Product unmarked as trending.'
        );
    }

    public function adminToggleActive(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_active ? 'Product activated.' : 'Product hidden.'
        );
    }

    // ==========================================
    // AFFILIATE LINKS MANAGEMENT (Admin)
    // ==========================================

    public function productAffiliateLinks(Product $product)
    {
        $links = $product->affiliateLinks;
        return $this->successResponse(
            AffiliateLinkResource::collection($links),
            'Affiliate links retrieved successfully.'
        );
    }

    public function adminCreateAffiliateLink(Request $request, Product $product)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_logo' => 'nullable|string|max:255',
            'affiliate_url' => 'required|string|url',
            'is_primary' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_primary'])) {
            $product->affiliateLinks()->update(['is_primary' => false]);
        }

        $link = $product->affiliateLinks()->create($validated);

        return $this->successResponse(
            new AffiliateLinkResource($link),
            'Affiliate link created successfully.',
            201
        );
    }

    public function adminUpdateAffiliateLink(Request $request, AffiliateLink $affiliateLink)
    {
        $validated = $request->validate([
            'store_name' => 'sometimes|string|max:255',
            'store_logo' => 'nullable|string|max:255',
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

    public function adminDeleteAffiliateLink(AffiliateLink $affiliateLink)
    {
        $affiliateLink->delete();
        return $this->successResponse(null, 'Affiliate link deleted successfully.');
    }

    // ==========================================
    // COLLECTIONS MANAGEMENT (Admin)
    // ==========================================

    public function adminCreateCollection(Request $request, User $user)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:collections,slug',
            'description' => 'nullable|string',
            'avatar' => 'nullable|string|max:500',
            'cover_image' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $maxOrder = Collection::where('influencer_id', $user->id)->max('display_order') ?? 0;

        $collection = Collection::create([
            ...$validated,
            'influencer_id' => $user->id,
            'display_order' => $maxOrder + 1,
        ]);

        return $this->successResponse(
            new CollectionResource($collection),
            'Collection created successfully.',
            201
        );
    }

    public function adminUpdateCollection(Request $request, Collection $collection)
    {
        if ($request->filled('slug')) {
            $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|nullable|string|max:255|unique:collections,slug,' . $collection->id,
            'description' => 'nullable|string',
            'avatar' => 'nullable|string|max:500',
            'cover_image' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'display_order' => 'nullable|integer|min:0',
        ]);

        $collection->update($validated);

        return $this->successResponse(
            new CollectionResource($collection),
            'Collection updated successfully.'
        );
    }

    public function adminDeleteCollection(Collection $collection)
    {
        $collection->delete();
        return $this->successResponse(null, 'Collection deleted successfully.');
    }

    public function adminAddProductsToCollection(Request $request, Collection $collection)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        $productIds = $request->product_ids;

        $maxOrder = DB::table('collection_product')
            ->where('collection_id', $collection->id)
            ->max('display_order') ?? 0;

        $pivotData = [];
        foreach ($productIds as $id) {
            $pivotData[$id] = ['display_order' => ++$maxOrder];
        }

        $collection->products()->syncWithoutDetaching($pivotData);

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Products added to collection successfully.'
        );
    }

    public function adminRemoveProductFromCollection(Collection $collection, $productId)
    {
        $collection->products()->detach($productId);

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Product removed from collection successfully.'
        );
    }

    public function adminReorderCollectionProducts(Request $request, Collection $collection)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.product_id' => 'required|exists:products,id',
            'orders.*.display_order' => 'required|integer|min:0',
        ]);

        $orders = $request->orders;

        DB::transaction(function () use ($collection, $orders) {
            foreach ($orders as $order) {
                $collection->products()->updateExistingPivot(
                    $order['product_id'],
                    ['display_order' => $order['display_order']]
                );
            }
        });

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Products reordered successfully.'
        );
    }

    // ==========================================
    // ANALYTICS & LOGS
    // ==========================================

    public function analytics(Request $request)
    {
        $days = $request->days ?? 30;
        $startDate = Carbon::now()->subDays($days);

        $totalUsers = User::count();
        $totalInfluencers = User::role('influencer')->count();
        $totalAdmins = User::role('admin')->count();
        $newUsers = User::where('created_at', '>=', $startDate)->count();

        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $featuredProducts = Product::where('is_featured', true)->count();
        $newProducts = Product::where('created_at', '>=', $startDate)->count();

        $totalClicks = Click::count();
        $recentClicks = Click::where('created_at', '>=', $startDate)->count();
        $uniqueVisitors = Click::where('created_at', '>=', $startDate)
            ->distinct('ip_address')
            ->count('ip_address');

        $avgDailyClicks = $days > 0 ? round($recentClicks / $days, 2) : 0;
        $ctr = $activeProducts > 0 ? round(($totalClicks / $activeProducts) * 100, 2) : 0;

        $topStores = Click::join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
            ->select('affiliate_links.store_name', DB::raw('count(*) as total_clicks'))
            ->groupBy('affiliate_links.store_name')
            ->orderBy('total_clicks', 'desc')
            ->limit(5)
            ->get();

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

    public function activityLogs(Request $request)
    {
        $days = $request->days ?? 7;
        $startDate = Carbon::now()->subDays($days);

        $registrations = User::where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $dailyClicks = Click::where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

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

    public function adminReorderProducts(Request $request, User $user) {
    $request->validate([
        'orders' => 'required|array',
        'orders.*.id' => 'required|exists:products,id',
        'orders.*.display_order' => 'required|integer|min:0',
    ]);

    $orders = $request->orders;

    DB::transaction(function () use ($orders, $user) {
        foreach ($orders as $order) {
            $product = Product::where('id', $order['id'])
                ->where('influencer_id', $user->id)
                ->first();

            if (!$product) {
                abort(404, "Product ID {$order['id']} not found for this influencer.");
            }

            $product->update(['display_order' => $order['display_order']]);
        }
    });

    return $this->successResponse(null, 'Products reordered successfully.');
    }

    public function updateInfluencerProfile(Request $request, User $user)
{
    $validated = $request->validate([
        'name' => 'sometimes|string|max:255',
        'username' => 'sometimes|string|max:255|unique:users,username,' . $user->id,
        'avatar' => 'nullable|string|max:255',
        'bio' => 'nullable|string|max:500',
        'category' => 'nullable|string|max:255',
        'contact_email' => 'nullable|email|max:255',
        'social_links' => 'nullable|array',
        'social_links.*' => 'nullable|string|url',
        'cover_image' => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($user, $validated) {
        // Update user table
        $userData = array_intersect_key($validated, array_flip(['name', 'username', 'avatar']));
        if (!empty($userData)) {
            $user->update($userData);
        }

        // Update profile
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
        new UserResource($user),
        'Influencer profile updated successfully.'
    );
}

/**
 * Reset influencer password (Admin only).
 */
public function resetInfluencerPassword(Request $request, User $user)
{
    $validated = $request->validate([
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user->password = Hash::make($validated['password']);
    $user->save();

    return $this->successResponse(
        null,
        'Password reset successfully.'
    );
}

/**
 * List all collections (Admin only).
 */
public function collections(Request $request)
{
    $query = Collection::with(['influencer:id,name,username,avatar'])
        ->withCount('products');

    if ($request->filled('influencer_id')) {
        $query->where('influencer_id', $request->influencer_id);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'ILIKE', "%{$search}%")
                ->orWhere('slug', 'ILIKE', "%{$search}%")
                ->orWhere('description', 'ILIKE', "%{$search}%");
        });
    }

    $collections = $query->orderBy('display_order', 'asc')
        ->orderBy('created_at', 'desc')
        ->paginate($request->per_page ?? 20);

    return $this->successResponse(
        CollectionResource::collection($collections),
        'Collections retrieved successfully.'
    );
}

/**
 * Show a single collection with products (Admin only).
 */
public function showCollection(Collection $collection)
{
    $collection->load([
        'influencer:id,name,username,avatar',
        'products',
    ]);

    return $this->successResponse(
        new CollectionResource($collection),
        'Collection retrieved successfully.'
    );
}

/**
 * Reorder products across platform (Admin only).
 */
public function adminReorderAllProducts(Request $request)
{
    $request->validate([
        'orders' => 'required|array|min:1',
        'orders.*.id' => 'required|exists:products,id',
        'orders.*.display_order' => 'required|integer|min:0',
    ]);

    $orders = $request->orders;

    DB::transaction(function () use ($orders) {
        $productIds = array_column($orders, 'id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($orders as $order) {
            $product = $products->get($order['id']);
            if ($product) {
                $product->update(['display_order' => $order['display_order']]);
            }
        }
    });

    Cache::forget('homepage_data');

    return $this->successResponse(
        null,
        'Products reordered successfully.'
    );
}
}