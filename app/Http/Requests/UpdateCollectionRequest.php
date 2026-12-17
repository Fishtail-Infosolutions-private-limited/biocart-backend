<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge([
                'slug' => Str::slug((string) $this->input('slug')),
            ]);
        }
    }

    public function rules(): array
    {
        $collection = $this->route('collection');
        return [
            'name' => 'sometimes|string|max:255',
            'slug' => 'sometimes|nullable|string|max:255|unique:collections,slug,' . $collection->id,
            'description' => 'nullable|string',
            'avatar' => 'nullable|string|max:500',
            'cover_image' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'display_order' => 'sometimes|integer|min:0',
        ];
    }
}
