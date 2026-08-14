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
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// ========================= Auth ============================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Google OAuth
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect']);
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback']);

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

// ========================= Verified & Role-based Routes ======================
Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    // ---------- Products (Influencer + Admin) ----------
    Route::get('/my-products', [ProductController::class, 'myProducts'])->middleware('role:influencer');

    Route::post('/products', [ProductController::class, 'store'])->middleware('role:influencer');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('role:influencer|admin');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('role:influencer|admin');

    Route::post('/products/reorder', [ProductController::class, 'reorder'])
        ->middleware('role:influencer');

    Route::post('/products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])->middleware('role:influencer');

    Route::post('/products/{product}/toggle-trending', [ProductController::class, 'toggleTrending'])->middleware('role:influencer');

    Route::post('/products/{product}/toggle-active', [ProductController::class, 'toggleActive'])->middleware('role:influencer');

    // ---------- Affiliate Links ----------
    Route::get('/products/{product}/affiliate-links', [AffiliateLinkController::class, 'index']);
    Route::post('/products/{product}/affiliate-links', [AffiliateLinkController::class, 'store']);
    Route::get('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'show']);
    Route::put('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'update']);
    Route::delete('/affiliate-links/{affiliateLink}', [AffiliateLinkController::class, 'destroy']);

    // Collections
    Route::get('/collections', [CollectionController::class, 'index']);
    Route::post('/collections', [CollectionController::class, 'store']);
    Route::get('/collections/{collection}', [CollectionController::class, 'show']);
    Route::put('/collections/{collection}', [CollectionController::class, 'update']);
    Route::delete('/collections/{collection}', [CollectionController::class, 'destroy']);

    // Collection products management
    Route::post('/collections/{collection}/products', [CollectionController::class, 'addProducts']);
    Route::delete('/collections/{collection}/products/{productId}', [CollectionController::class, 'removeProduct']);
    Route::post('/collections/{collection}/reorder', [CollectionController::class, 'reorderProducts']);

    // Analytics influencer
    Route::get('/analytics', [AnalyticsController::class, 'index']);
    Route::get('/analytics/products', [AnalyticsController::class, 'productAnalytics']);
    Route::get('/analytics/daily', [AnalyticsController::class, 'dailyAnalytics']);
    Route::get('/analytics/stores', [AnalyticsController::class, 'storeAnalytics']);
    Route::get('/analytics/top-products', [AnalyticsController::class, 'topProducts']);
    Route::get('/analytics/countries', [AnalyticsController::class, 'countryAnalytics']);
    Route::get('/analytics/devices', [AnalyticsController::class, 'deviceAnalytics']);
});


// ================= Admin Only ===================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // Admin product list
    Route::get('/admin/products', function () {
        return ProductResource::collection(Product::with('influencer')->paginate(20));
    });

    // Category Management (Admin only)
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
});


// ---------- Admin dashboard and management routes ----------
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // User Management
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/users/{user}', [AdminController::class, 'showUser']);
    Route::post('/users/influencer', [AdminController::class, 'createInfluencer']);
    Route::put('/users/{user}/suspend', [AdminController::class, 'suspendUser']);
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
    //role update will be added later
    // Route::put('/users/{user}/role', [AdminController::class, 'updateRole']);

    // Product Management
    Route::get('/products', [AdminController::class, 'products']);
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct']);

    // Analytics
    Route::get('/analytics', [AdminController::class, 'analytics']);
    Route::get('/activity-logs', [AdminController::class, 'activityLogs']);

    //Influencer Management
    // ---------- Admin Manage Influencer Products and Collections ----------
    Route::get('/users/{user}/products', [AdminController::class, 'influencerProducts']);
    Route::get('/users/{user}/collections', [AdminController::class, 'influencerCollections']);
    Route::post('/users/{user}/products', [AdminController::class, 'adminCreateProduct']);

    // ---------- Admin Manage Any Product ----------
    Route::put('/products/{product}', [AdminController::class, 'adminUpdateProduct']);
    Route::delete('/products/{product}', [AdminController::class, 'adminDeleteProduct']);
    Route::post('/products/{product}/toggle-featured', [AdminController::class, 'adminToggleFeatured']);
    Route::post('/products/{product}/toggle-trending', [AdminController::class, 'adminToggleTrending']);
    Route::post('/products/{product}/toggle-active', [AdminController::class, 'adminToggleActive']);

    // ---------- Admin Manage Affiliate Links ----------
    Route::get('/products/{product}/affiliate-links', [AdminController::class, 'productAffiliateLinks']);
    Route::put('/affiliate-links/{affiliateLink}', [AdminController::class, 'adminUpdateAffiliateLink']);
    Route::delete('/affiliate-links/{affiliateLink}', [AdminController::class, 'adminDeleteAffiliateLink']);
});



// ---------- Admin Banner Management ----------
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/banners', [BannerController::class, 'store']);
    Route::put('/banners/{banner}', [BannerController::class, 'update']);
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy']);
});


//==================== public routes=======================
// ---------- Password Reset ----------
Route::post('/forgot-password', [PasswordResetController::class, 'forgot']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);
Route::post('/verify-reset-token', [PasswordResetController::class, 'verifyToken']);

// ---------- Public Product Routes ----------
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/click/{affiliateLink}', [ClickController::class, 'track'])->name('click.track');

// ---------- Public Category Routes ----------
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// ---------- Public Collection Routes ----------
Route::get('/influencers/{username}', [InfluencerController::class, 'show']);

Route::get('/banners', [BannerController::class, 'index']);
Route::get('/home', [HomepageController::class, 'index']);
Route::get('/search', [SearchController::class, 'search']);
