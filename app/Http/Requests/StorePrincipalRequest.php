<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePrincipalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && (bool) Auth::user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'badge' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', 'in:online,draft'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'logo_url' => ['nullable', 'string', 'max:2048'],
            'profile_images_items' => ['nullable', 'array'],
            'profile_images_items.*.file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'profile_images_items.*.url' => ['nullable', 'string', 'max:2048'],
            'categories' => ['nullable', 'array'],
            'categories.*.id' => ['nullable', 'integer'],
            'categories.*.name' => ['required', 'string', 'max:150'],
            'categories.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'categories.*.image_url' => ['nullable', 'string', 'max:2048'],
            'categories.*.subcategories' => ['nullable', 'array'],
            'categories.*.subcategories.*.id' => ['nullable', 'integer'],
            'categories.*.subcategories.*.name' => ['required', 'string', 'max:150'],
            'categories.*.subcategories.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'categories.*.subcategories.*.image_url' => ['nullable', 'string', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama prinsipal',
            'address' => 'Alamat',
            'badge' => 'Badge / Label Singkat',
            'description' => 'Deskripsi profil prinsipal',
            'status' => 'Status',
            'logo_file' => 'Logo',
            'logo_url' => 'URL logo',
            'profile_images_items.*.file' => 'File foto profil',
            'profile_images_items.*.url' => 'URL foto profil',
            'categories.*.name' => 'Nama kategori utama',
            'categories.*.subcategories.*.name' => 'Nama sub-kategori',
        ];
    }
}
