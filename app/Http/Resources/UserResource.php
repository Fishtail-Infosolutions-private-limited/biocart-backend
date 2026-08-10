<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'username'   => $this->username,
            'avatar'     => $this->avatar,
            'role'       => $this->roles->first()->name ?? 'influencer',
            'profile'    => $this->whenLoaded('profile', function () {
                return [
                    'bio'          => $this->profile->bio,
                    'category'     => $this->profile->category,
                    'contact_email' => $this->profile->contact_email,
                    'social_links' => $this->profile->social_links,
                    'cover_image'  => $this->profile->cover_image,
                ];
            }),
            'products'   => ProductResource::collection($this->whenLoaded('products')),
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
        ];
    }
}
