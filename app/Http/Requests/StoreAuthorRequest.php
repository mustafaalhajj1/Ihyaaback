<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'bio'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'death_date'  => 'nullable|date|after_or_equal:birth_date',
            'gender'      => 'required|in:male,female', // أو حسب القيم عندك في القاعدة
            'image_path'  => 'nullable|string', 
        ];
    }
}