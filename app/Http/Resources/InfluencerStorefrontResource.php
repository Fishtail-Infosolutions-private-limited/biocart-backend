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

            // Collections (lightweight – no products inside)
            'collections' => $this->collections()
                ->where('is_active', true)
                ->orderBy('display_order', 'asc')
                ->get(['id', 'name', 'slug', 'description', 'display_order', 'is_active'])
                ->map(function ($collection) {
                    return [
                        'id'            => $collection->id,
                        'name'          => $collection->name,
                        'slug'          => $collection->slug,
                        'description'   => $collection->description,
                        'display_order' => $collection->display_order,
                        'is_active'     => $collection->is_active,
                    ];
                }),
        ];
    }
}