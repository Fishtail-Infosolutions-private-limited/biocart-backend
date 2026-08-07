<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InfluencerStorefrontResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'influencer' => new UserResource($this->load('profile')),

            // Featured products (only active)
            'featured_products' => ProductResource::collection(
                $this->products()
                    ->active()
                    ->featured()
                    ->orderBy('display_order')
                    ->get()
            ),

            // Trending products (only active)
            // 'trending_products' => ProductResource::collection(
            //     $this->products()
            //         ->active()
            //         ->trending()
            //         ->orderBy('display_order')
            //         ->get()
            // ),

            // All active products (paginated)
            'products' => ProductResource::collection(
                $this->products()
                    ->active()
                    ->orderBy('display_order')
                    ->paginate(20)
            ),

            // Collections with their products (only active collections)
            // 'collections' => CollectionResource::collection(
            //     $this->collections()
            //         ->where('is_active', true)
            //         ->orderBy('display_order')
            //         ->with(['products' => function ($query) {
            //             $query->active()->orderBy('display_order');
            //         }])
            //         ->get()
            // ),
        ];
    }
}
