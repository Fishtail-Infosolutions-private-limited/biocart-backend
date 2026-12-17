<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProductsToCollectionRequest;
use App\Http\Requests\StoreCollectionRequest;
use App\Http\Requests\UpdateCollectionRequest;
use App\Http\Resources\CollectionResource;
use App\Models\Collection;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;

class CollectionController extends Controller {
    use ApiResponse, AuthorizesRequests;

    /**
     * Get influencer's collections (authenticated).
     */
    public function index(Request $request)
    {
        $collections = Collection::with('products')
            ->where('influencer_id', auth()->id())
            ->orderBy('display_order')
            ->paginate($request->per_page ?? 20);

        return $this->successResponse(
            CollectionResource::collection($collections),
            'Collections retrieved successfully.'
        );
    }

    /**
     * Create a new collection.
     */
    public function store(StoreCollectionRequest $request)
    {
        $validated = $request->validated();

        $collection = DB::transaction(function () use ($validated) {
            $maxOrder = Collection::where('influencer_id', auth()->id())
                ->max('display_order') ?? 0;

            return Collection::create([
                ...$validated,
                'influencer_id' => auth()->id(),
                'display_order' => $maxOrder + 1,
            ]);
        });

        return $this->successResponse(
            new CollectionResource($collection),
            'Collection created successfully.',
            201
        );
    }

    /**
     * Show a single collection (only if owned).
     */
    public function show(Collection $collection)
    {
        $this->authorize('view', $collection);
        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Collection retrieved successfully.'
        );
    }

    /**
     * Update a collection.
     */
    public function update(UpdateCollectionRequest $request, Collection $collection)
    {
        $this->authorize('update', $collection);

        $collection->update($request->validated());

        return $this->successResponse(
            new CollectionResource($collection),
            'Collection updated successfully.'
        );
    }

    /**
     * Delete a collection (removes pivot records too).
     */
    public function destroy(Collection $collection)
    {
        $this->authorize('delete', $collection);

        $collection->delete();

        return $this->successResponse(null, 'Collection deleted successfully.');
    }

    /**
     * Add products to a collection.
     */
    public function addProducts(AddProductsToCollectionRequest $request, Collection $collection)
    {
        $this->authorize('update', $collection);

        $productIds = $request->product_ids;

        $maxOrder = DB::table('collection_product')
            ->where('collection_id', $collection->id)
            ->max('display_order') ?? 0;

        $pivotData = [];
        foreach ($productIds as $id) {
            $pivotData[$id] = ['display_order' => ++$maxOrder];
        }

        $collection->products()->syncWithoutDetaching($pivotData);

        $collection->unsetRelation('products');

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Products added to collection successfully.'
        );
    }

    /**
     * Remove a specific product from a collection.
     */
    public function removeProduct(Collection $collection, $productId)
    {
        $this->authorize('update', $collection);

        $collection->products()->detach($productId);

        $collection->unsetRelation('products');

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Product removed from collection successfully.'
        );
    }

    /**
     * Reorder products within a collection.
     */
    public function reorderProducts(Request $request, Collection $collection)
    {
        $this->authorize('update', $collection);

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

        $collection->unsetRelation('products');

        return $this->successResponse(
            new CollectionResource($collection->load('products')),
            'Products reordered within collection successfully.'
        );
    }

        public function publicIndex(Request $request)
    {
        $query = Collection::with(['influencer' => function ($q) {
                $q->select('id', 'name', 'username', 'avatar');
            }])
            ->where('is_active', true);

        // Filter by influencer (if provided)
        if ($request->has('influencer_id')) {
            $query->where('influencer_id', $request->influencer_id);
        }

        // Filter by username (if provided)
        if ($request->has('username')) {
            $query->whereHas('influencer', function ($q) use ($request) {
                $q->where('username', $request->username);
            });
        }

        $collections = $query->orderBy('display_order')
            ->paginate($request->per_page ?? 20);

        return $this->successResponse(
            CollectionResource::collection($collections),
            'Collections retrieved successfully.'
        );
    }

    /**
     * Public: Get a single collection with its products.
     */
    public function publicShow(Collection $collection)
    {
        return $this->respondWithPublicCollection($collection);
    }

    /**
     * Public: Get a single collection by slug with its products.
     */
    public function publicShowBySlug(string $slug)
    {
        $collection = Collection::where('slug', $slug)->first();

        if (!$collection) {
            return $this->errorResponse('Collection not found.', null, 404);
        }

        return $this->respondWithPublicCollection($collection);
    }

    private function respondWithPublicCollection(Collection $collection)
    {
        if (!$collection->is_active) {
            return $this->errorResponse('Collection not found.', null, 404);
        }

        if (!$collection->influencer || !$collection->influencer->is_active) {
            return $this->errorResponse('Collection not found.', null, 404);
        }

        $collection->load([
            'influencer' => function ($q) {
                $q->select('id', 'name', 'username', 'avatar');
            },
            'influencer.profile',
            'influencer.roles',
            'products' => function ($q) {
                $q->active();
            },
            'products.category',
            'products.influencer' => function ($q) {
                $q->select('id', 'name', 'username');
            },
        ]);

        return $this->successResponse(
            new CollectionResource($collection),
            'Collection retrieved successfully.'
        );
    }
}
