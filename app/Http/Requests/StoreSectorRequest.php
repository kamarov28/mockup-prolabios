<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreSectorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'id' => 'required|alpha_dash|max:100',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'translations' => 'nullable|array',
            'translations.en' => 'nullable|array',
            'translations.en.name' => 'nullable|string|max:255',
            'translations.en.description' => 'nullable|string|max:10000',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_url' => ['nullable', 'string', 'max:2000', 'regex:/^(\/|https?:\/\/)/i'],
        ];
    }
}
