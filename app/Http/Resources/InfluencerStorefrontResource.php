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

            // Featured products – limit 6, latest first
            'featured_products' => ProductResource::collection(
                $this->products()
                    ->active()
                    ->featured()
                    ->orderBy('created_at', 'desc')
                    ->limit(6)
                    ->get()
            ),

            // Trending products – limit 6, latest first
            'trending_products' => ProductResource::collection(
                $this->products()
                    ->active()
                    ->trending()
                    ->orderBy('created_at', 'desc')
                    ->limit(6)
                    ->get()
            ),

            // All active products – paginated (20 per page)
            'products' => ProductResource::collection(
                $this->products()
                    ->active()
                    ->orderBy('display_order', 'asc')
                    ->paginate(20)
            ),
            // 'collections' => $this->collections()
            //     ->where('is_active', true)
            //     ->orderBy('display_order', 'asc')
            //     ->get(['id', 'name', 'slug', 'description', 'display_order', 'is_active'])
            //     ->map(function ($collection) {
            //         return [
            //             'id'            => $collection->id,
            //             'name'          => $collection->name,
            //             'slug'          => $collection->slug,
            //             'description'   => $collection->description,
            //             'display_order' => $collection->display_order,
            //             'is_active'     => $collection->is_active,
            //         ];
            //     }),
        ];
    }
}
