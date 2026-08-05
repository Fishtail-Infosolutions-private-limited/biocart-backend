<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'           => 'sometimes|string|max:255',
            'username'       => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('users')->ignore($this->user()->id),
            ],
            'avatar'         => 'sometimes|nullable|string|url',
            'bio'            => 'sometimes|nullable|string|max:500',
            'category'       => 'sometimes|nullable|string|max:255',
            'contact_email'  => 'sometimes|nullable|email|max:255',
            'social_links'   => 'sometimes|nullable|array',
            'social_links.*' => 'nullable|string|url',
            'cover_image'    => 'sometimes|nullable|string|url',
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'This username is already taken.',
            'social_links.*.url' => 'Each social link must be a valid URL.',
        ];
    }
}
