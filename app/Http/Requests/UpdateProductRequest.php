<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id'       => 'nullable|exists:categories,id',
            'title'             => 'sometimes|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'full_description'  => 'nullable|string',
            'review'            => 'nullable|string',
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'nullable|max:255|string',
            'price'             => 'nullable|numeric|min:0',
            'discount_price'    => 'nullable|numeric|min:0|lt:price',
            'coupon_code'       => 'nullable|string|max:50',
            'is_featured'       => 'sometimes|boolean',
            'is_trending'       => 'sometimes|boolean',
            'is_active'         => 'sometimes|boolean',
            'display_order'     => 'sometimes|integer|min:0',
        ];
    }
}
