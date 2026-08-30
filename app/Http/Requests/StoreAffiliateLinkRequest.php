<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAffiliateLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'store_name' => 'required|string|max:255',
            'store_logo' => 'nullable|string|max:255',
            'affiliate_url' => 'required|string|url',
            'is_primary' => 'sometimes|boolean',
        ];
    }
}
