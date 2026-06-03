<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => ['required', 'confirmed', Password::min(8)],
            'contact_info' => 'nullable|string',
            // ✅ role_id أصبح nullable — الـ Controller يضبطه تلقائياً (2=ناشر، 3=زائر)
            'role_id'      => 'nullable|exists:roles,id',
        ];
    }
}