<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    use AuthorizesRequests, ApiResponse;

    /**
     * List products (with filters).
     * Public access - no auth required.
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'influencer'])->active();

        // Filter by influencer
        if ($request->has('influencer_id')) {
            $query->where('influencer_id', $request->influencer_id);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured) {
            $query->featured();
        }

        // Filter by trending
        if ($request->has('trending') && $request->trending) {
            $query->trending();
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('short_description', 'LIKE', "%{$search}%")
                    ->orWhere('full_description', 'LIKE', "%{$search}%");
            });
        }

        // Order
        $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');

        $products = $query->paginate($request->per_page ?? 20);

        return $this->successResponse(
            ProductResource::collection($products),
            'Products retrieved successfully.'
        );
    }

    /**
     * Store a new product (Influencer only).
     */
    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        $product = DB::transaction(function () use ($validated) {
            // Get the max display_order for this influencer
            $maxOrder = Product::where('influencer_id', auth()->id())
                ->max('display_order') ?? 0;

            $product = Product::create([
                ...$validated,
                'influencer_id' => auth()->id(),
                'display_order' => $maxOrder + 1,
            ]);

            return $product;
        });

        return $this->successResponse(
            new ProductResource($product->load('category')),
            'Product created successfully.',
            201
        );
    }

    /**
     * Show a single product (public).
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            return $this->errorResponse(
                'Product not found.',
                null,
                404
            );
        }

        return $this->successResponse(
            new ProductResource($product->load(['category', 'influencer', 'affiliateLinks'])),
            'Product retrieved successfully.'
       
     );
    }
    public function showBySlug($slug){
        $product = Product::where('slug', $slug)->first();

        if (!$product || !$product->is_active) {
            return $this->errorResponse('Product not found.', null, 404);
        }

        return $this->successResponse(
            new ProductResource($product->load(['category', 'influencer', 'affiliateLinks'])),
            'Product retrieved successfully.'
        );
    }

    /**
     * Update a product (Influencer or Admin).
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validated();
        $product->update($validated);

        return $this->successResponse(
            new ProductResource($product->load('category')),
            'Product updated successfully.'
        );
    }

    /**
     * Delete a product (Influencer or Admin).
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();
        Cache::forget('homepage_data');

        return $this->successResponse(
            null,
            'Product deleted successfully.'
        );
    }

    /**
     * Bulk delete selected products (Influencer only).
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $deletedCount = Product::where('influencer_id', auth()->id())
            ->whereIn('id', $validated['ids'])
            ->delete();

        Cache::forget('homepage_data');

        return $this->successResponse(
            ['deleted_count' => $deletedCount],
            "{$deletedCount} product(s) deleted successfully."
        );
    }

    /**
     * Delete all products owned by the authenticated influencer.
     */
    public function destroyAll()
    {
        $deletedCount = Product::where('influencer_id', auth()->id())->delete();

        Cache::forget('homepage_data');

        return $this->successResponse(
            ['deleted_count' => $deletedCount],
            "{$deletedCount} product(s) deleted successfully."
        );
    }

    /**
     * Reorder products (Influencer only).
     */
    public function reorder(ReorderProductsRequest $request)
    {
        $orders = $request->orders;

        DB::transaction(function () use ($orders) {
            $productIds = array_column($orders, 'id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($orders as $order) {
                $product = $products->get($order['id']);

                if (!$product || $product->influencer_id !== auth()->id()) {
                    abort(403, 'You do not own product ID ' . $order['id']);
                }

                $product->update(['display_order' => $order['display_order']]);
            }
        });

        return $this->successResponse(
            null,
            'Products reordered successfully.'
        );
    }

    /**
     * Toggle featured status (Influencer only).
     */
    public function toggleFeatured(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_featured = !$product->is_featured;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_featured ? 'Product marked as featured.' : 'Product unmarked as featured.'
        );
    }

    /**
     * Toggle trending status (Influencer only).
     */
    public function toggleTrending(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_trending = !$product->is_trending;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_trending ? 'Product marked as trending.' : 'Product unmarked as trending.'
        );
    }

    /**
     * Toggle active/hidden status (Influencer only).
     */
    public function toggleActive(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_active = !$product->is_active;
        $product->save();

        return $this->successResponse(
            new ProductResource($product),
            $product->is_active ? 'Product activated.' : 'Product hidden.'
        );
    }

    /**
     * Get products for the authenticated influencer.
     */
    public function myProducts(Request $request)
    {
        $query = Product::with(['category'])
            ->where('influencer_id', auth()->id());

        // Filter by active status
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        // Filter by featured
        if ($request->has('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Filter by trending
        if ($request->has('trending')) {
            $query->where('is_trending', $request->boolean('trending'));
        }

        $products = $query->orderBy('display_order', 'asc')->paginate($request->per_page ?? 20);

        return $this->successResponse(
            ProductResource::collection($products),
            'Your products retrieved successfully.'
        );
    }
}
