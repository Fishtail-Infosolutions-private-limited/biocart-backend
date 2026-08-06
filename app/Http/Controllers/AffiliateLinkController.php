<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAffiliateLinkRequest;
use App\Http\Requests\UpdateAffiliateLinkRequest;
use App\Http\Resources\AffiliateLinkResource;
use App\Models\AffiliateLink;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class AffiliateLinkController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    /**
     * Get all affiliate links for a product (influencer only)
     */
    public function index(Product $product)
    {
        // Ensure the influencer owns the product
        $this->authorize('view', $product);

        $links = $product->affiliateLinks;
        return $this->successResponse(
            AffiliateLinkResource::collection($links),
            'Affiliate links retrieved successfully.'
        );
    }

    /**
     * Store a new affiliate link for a product.
     */
    public function store(StoreAffiliateLinkRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validated();

        // If is_primary is set to true, unset others for this product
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

    /**
     * Show a specific affiliate link.
     */
    public function show(AffiliateLink $affiliateLink)
    {
        $this->authorize('view', $affiliateLink->product);
        return $this->successResponse(
            new AffiliateLinkResource($affiliateLink),
            'Affiliate link retrieved successfully.'
        );
    }

    /**
     * Update an affiliate link.
     */
    public function update(UpdateAffiliateLinkRequest $request, AffiliateLink $affiliateLink)
    {
        $this->authorize('update', $affiliateLink->product);

        $validated = $request->validated();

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
     * Delete an affiliate link.
     */
    public function destroy(AffiliateLink $affiliateLink)
    {
        $this->authorize('update', $affiliateLink->product);
        $affiliateLink->delete();

        return $this->successResponse(null, 'Affiliate link deleted successfully.');
    }
}
