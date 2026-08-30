<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'slug'           => $this->slug,
            'images'         => $this->images,
            'price'          => $this->price,
            'discount_price' => $this->discount_price,
            'category_name'  => $this->category?->name,
            'is_featured'      => $this->is_featured,
            'is_trending'      => $this->is_trending,
            'is_active'        => $this->is_active,
        ];
    }
}
