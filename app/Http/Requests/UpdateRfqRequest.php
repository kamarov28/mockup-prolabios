<?php

namespace App\Http\Requests;

use App\Enums\RfqStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateRfqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && (bool) Auth::user()?->canManageRfqs();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(RfqStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'Status',
            'admin_notes' => 'Catatan internal',
        ];
    }
}
