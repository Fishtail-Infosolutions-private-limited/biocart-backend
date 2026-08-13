<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'full_description' => $this->full_description,
            'review' => $this->review,
            'images' => $this->images,
            'price' => $this->price,
            'discount_price' => $this->discount_price,
            'coupon_code' => $this->coupon_code,
            'display_order' => isset($this->pivot->display_order) ? (int)$this->pivot->display_order : $this->display_order,
            'is_featured' => $this->is_featured,
            'is_trending' => $this->is_trending,
            'is_active' => $this->is_active,
            'pivot' => $this->when(isset($this->pivot), function () {
                return [
                    'collection_id' => $this->pivot->collection_id ?? null,
                    'product_id' => $this->pivot->product_id ?? null,
                    'display_order' => isset($this->pivot->display_order) ? (int)$this->pivot->display_order : null,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'affiliate_links' => AffiliateLinkResource::collection($this->whenLoaded('affiliateLinks')),
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                ];
            }),
            'influencer' => $this->whenLoaded('influencer', function () {
                return [
                    'id' => $this->influencer->id,
                    'name' => $this->influencer->name,
                    'username' => $this->influencer->username,
                    'avatar' => $this->influencer->avatar,
                ];
            }),
        ];
    }
}
