<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'       => 'nullable|exists:categories,id',
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'full_description'  => 'nullable|string',
            'review'            => 'nullable|string',
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'nullable|max:255',
            'price'             => 'nullable|numeric|min:0',
            'discount_price'    => 'nullable|numeric|min:0|lt:price',
            'coupon_code'       => 'nullable|string|max:50',
            'is_featured'       => 'sometimes|boolean',
            'is_trending'       => 'sometimes|boolean',
            'is_active'         => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'discount_price.lt' => 'Discount price must be less than the regular price.',
            'images.*.url' => 'Each image must be a valid URL.',
        ];
    }
}
