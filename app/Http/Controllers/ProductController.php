<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderProductsRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * List products (with filters).
     * Public access - no auth required.
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'influencer'])->active();

        // Filter by influencer (if provided)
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

        return ProductResource::collection($products);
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

        return new ProductResource($product->load('category'));
    }

    /**
     * Show a single product (public).
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        return new ProductResource($product->load(['category', 'influencer']));
    }

    /**
     * Update a product (Influencer or Admin).
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        // Check ownership: influencer can only update own products
        $this->authorize('update', $product);

        $validated = $request->validated();

        $product->update($validated);

        return new ProductResource($product->load('category'));
    }

    /**
     * Delete a product (Influencer or Admin).
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }

    /**
     * Reorder products (Influencer only).
     */
    public function reorder(ReorderProductsRequest $request)
    {
        $orders = $request->orders;

        DB::transaction(function () use ($orders) {
            foreach ($orders as $order) {
                $product = Product::find($order['id']);

                // Ensure influencer owns this product
                if ($product->influencer_id !== auth()->id()) {
                    abort(403, 'You do not own product ID ' . $order['id']);
                }

                $product->update(['display_order' => $order['display_order']]);
            }
        });

        return response()->json([
            'message' => 'Products reordered successfully.',
        ]);
    }

    /**
     * Toggle featured status (Influencer only).
     */
    public function toggleFeatured(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_featured = !$product->is_featured;
        $product->save();

        return new ProductResource($product);
    }

    /**
     * Toggle trending status (Influencer only).
     */
    public function toggleTrending(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_trending = !$product->is_trending;
        $product->save();

        return new ProductResource($product);
    }

    /**
     * Toggle active/hidden status (Influencer only).
     */
    public function toggleActive(Product $product)
    {
        $this->authorize('update', $product);

        $product->is_active = !$product->is_active;
        $product->save();

        return new ProductResource($product);
    }

    /**
     * Get products for the authenticated influencer.
     */
    public function myProducts(Request $request)
    {
        $query = Product::with(['category'])
            ->where('influencer_id', auth()->id());

        // Filter by active/featured/trending
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        $products = $query->orderBy('display_order', 'asc')->paginate(20);

        return ProductResource::collection($products);
    }
}
