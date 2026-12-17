<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AffiliateLinkController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClickController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\InfluencerController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;



Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working',
    ]);
});
// ========================= PUBLIC ROUTES =========================
// ---------- Password Reset ----------
Route::post('/forgot-password', [PasswordResetController::class, 'forgot']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);
Route::post('/verify-reset-token', [PasswordResetController::class, 'verifyToken']);

// ---------- Public Product Routes ----------
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/slug/{slug}', [ProductController::class, 'showBySlug']);
Route::get('/click/{affiliateLink}', [ClickController::class, 'track'])->name('click.track');

// ---------- Public Category Routes ----------
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);


// ---------- Public Influencer Storefront ----------
Route::get('/influencers/{username}/profile', [StorefrontController::class, 'profile']); 
Route::get('/influencers/{username}/featured', [StorefrontController::class, 'featured']); 
Route::get('/influencers/{username}/trending', [StorefrontController::class, 'trending']); 
Route::get('/influencers/{username}/search', [StorefrontController::class, 'search']);


// ---------- Public Banners & Homepage ----------
Route::get('/banners', [BannerController::class, 'index']);
Route::get('/home', [HomepageController::class, 'index']);

// ---------- Public Search ----------
Route::get('/search', [SearchController::class, 'search']);

// --------- Public Collections ---------
Route::get('/public/collections', [CollectionController::class, 'publicIndex']);
Route::get('/public/collections/slug/{slug}', [CollectionController::class, 'publicShowBySlug']);
Route::get('/public/collections/{collection}', [CollectionController::class, 'publicShow']);



// ========================= AUTH ============================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Google OAuth
// Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect']);
// Route::get('/auth/google/callback', [AuthController::class, 'googleCallback']);

// Email Verification
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::post('/email/resend-by-email', [EmailVerificationController::class, 'resendByEmail'])
    ->middleware('throttle:6,1');

Route::post('/email/resend', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth:sanctum', 'throttle:6,1']);

// ----------- Authenticated User ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
});

// ========================= VERIFIED & ROLE-BASED ROUTES =========================
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    // ---------- Products ----------
    Route::get('/my-products', [ProductController::class, 'myProducts'])->middleware('role:influencer');
    Route::post('/products', [ProductController::class, 'store'])->middleware('role:influencer');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('role:influencer|admin');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:influencer|admin');
    Route::post('/products/reorder', [ProductController::class, 'reorder'])
        ->middleware('role:influencer');
    Route::post('/products/bulk-delete', [ProductController::class, 'bulkDestroy'])
        ->middleware('role:influencer');
    Route::post('/products/delete-all', [ProductController::class, 'destroyAll'])
        ->middleware('role:influencer');

    // ---------- Product Toggles ----------
    Route::post('/products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])
        ->middleware('role:influencer');
    Route::post('/products/{product}/toggle-trending', [ProductController::class, 'toggleTrending'])
        ->middleware('role:influencer');
    Route::post('/products/{product}/toggle-active', [ProductController::class, 'toggleActive'])
        ->middleware('role:influencer');

    // ---------- Affiliate Links ----------
    Route::get('/products/{product}/affiliate-links', [AffiliateLinkController::class, 'index']);
    Route::post('/products/{product}/affiliate-links', [AffiliateLinkController::class, 'store']);
    Route::get('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'show']);
    Route::put('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'update']);
    Route::delete('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'destroy']);

    // ---------- Collections ----------
    Route::get('/collections', [CollectionController::class, 'index']);
    Route::post('/collections', [CollectionController::class, 'store']);
    Route::get('/collections/{collection}', [CollectionController::class, 'show']);
    Route::put('/collections/{collection}', [CollectionController::class, 'update']);
    Route::delete('/collections/{collection}', [CollectionController::class, 'destroy']);

    // ---------- Collection Products ----------
    Route::post('/collections/{collection}/products', [CollectionController::class, 'addProducts']);
    Route::delete('/collections/{collection}/products/{productId}', [CollectionController::class, 'removeProduct']);
    Route::post('/collections/{collection}/reorder', [CollectionController::class, 'reorderProducts']);

    // ---------- Influencer Analytics ----------
    Route::get('/analytics', [AnalyticsController::class, 'index']);
    Route::get('/analytics/products', [AnalyticsController::class, 'productAnalytics']);
    Route::get('/analytics/daily', [AnalyticsController::class, 'dailyAnalytics']);
    Route::get('/analytics/stores', [AnalyticsController::class, 'storeAnalytics']);
    Route::get('/analytics/top-products', [AnalyticsController::class, 'topProducts']);
    Route::get('/analytics/countries', [AnalyticsController::class, 'countryAnalytics']);
    Route::get('/analytics/devices', [AnalyticsController::class, 'deviceAnalytics']);
});

// ========================= ADMIN ONLY =========================
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {

    // ---------- Dashboard ----------
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // ---------- User Management ----------
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/users/{user}', [AdminController::class, 'showUser']);
    Route::post('/users/influencer', [AdminController::class, 'createInfluencer']);
    Route::put('/users/{user}/suspend', [AdminController::class, 'suspendUser']);
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
    Route::put('/users/{user}/role', [AdminController::class, 'updateRole']);

    Route::get('/users/{user}/profile', [AdminController::class, 'showInfluencerProfile']);
    Route::put('/users/{user}/profile', [AdminController::class, 'updateInfluencerProfile']);
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetInfluencerPassword']);

    // ---------- Admin Product Management ----------
    Route::get('/products', [AdminController::class, 'products']);
    Route::post('/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts']);
    Route::post('/products/delete-all', [AdminController::class, 'deleteAllProducts']);
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct']);

    // ---------- Admin Influencer Content ----------
    Route::get('/users/{user}/products', [AdminController::class, 'influencerProducts']);
    Route::get('/users/{user}/collections', [AdminController::class, 'influencerCollections']);

    // ---------- Admin Create Product for Influencer ----------
    Route::post('/users/{user}/products', [AdminController::class, 'adminCreateProduct']);

    // ---------- Admin Manage Any Product ----------
    Route::put('/products/{product}', [AdminController::class, 'adminUpdateProduct']);
    Route::delete('/products/{product}', [AdminController::class, 'adminDeleteProduct']);
    Route::post('/products/{product}/toggle-featured', [AdminController::class, 'adminToggleFeatured']);
    Route::post('/products/{product}/toggle-trending', [AdminController::class, 'adminToggleTrending']);
    Route::post('/products/{product}/toggle-active', [AdminController::class, 'adminToggleActive']);

    // ---------- Admin Manage Affiliate Links ----------
    Route::get('/products/{product}/affiliate-links', [AdminController::class, 'productAffiliateLinks']);
    Route::post('/products/{product}/affiliate-links', [AdminController::class, 'adminCreateAffiliateLink']);
    Route::put('/affiliate-links/{affiliateLink}', [AdminController::class, 'adminUpdateAffiliateLink']);
    Route::delete('/affiliate-links/{affiliateLink}', [AdminController::class, 'adminDeleteAffiliateLink']);

    // ---------- Admin Manage Collections ----------
    Route::get('/collections', [AdminController::class, 'collections']);
    Route::get('/collections/{collection}', [AdminController::class, 'showCollection']);
    Route::post('/users/{user}/collections', [AdminController::class, 'adminCreateCollection']);
    Route::put('/collections/{collection}', [AdminController::class, 'adminUpdateCollection']);
    Route::delete('/collections/{collection}', [AdminController::class, 'adminDeleteCollection']);
    Route::post('/collections/{collection}/products', [AdminController::class, 'adminAddProductsToCollection']);
    Route::delete('/collections/{collection}/products/{productId}', [AdminController::class, 'adminRemoveProductFromCollection']);
    Route::post('/collections/{collection}/reorder', [AdminController::class, 'adminReorderCollectionProducts']);

    // ---------- Admin Category Management ----------
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    // ---------- Admin Banner Management ----------
    Route::post('/banners', [BannerController::class, 'store']);
    Route::put('/banners/{banner}', [BannerController::class, 'update']);
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy']);

    // ---------- Admin Analytics ----------
    Route::get('/analytics', [AdminController::class, 'analytics']);
    Route::get('/activity-logs', [AdminController::class, 'activityLogs']);


    // Admin reorder all products for an influencer
    Route::post('/users/{user}/products/reorder', [AdminController::class, 'adminReorderProducts']);
    Route::post('/products/reorder', [AdminController::class, 'adminReorderAllProducts']);
});

