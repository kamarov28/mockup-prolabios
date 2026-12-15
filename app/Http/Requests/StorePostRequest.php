<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && (bool) Auth::user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'content' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_url' => 'nullable|string|max:1024',
            'status_option' => 'nullable|string|in:online_now,scheduled,draft',
            'publish_date' => 'nullable|date',
            'is_featured' => 'nullable',
            'highlight' => 'nullable',
            'translations' => 'nullable|array',
            'translations.en' => 'nullable|array',
            'translations.en.title' => 'nullable|string|max:255',
            'translations.en.content' => 'nullable|string',
        ];
    }
}
