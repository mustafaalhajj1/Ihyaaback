<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAuthorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'sometimes|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'bio'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'death_date'  => 'nullable|date|after_or_equal:birth_date',
            'gender'      => 'sometimes|in:male,female',
            'image_path'  => 'nullable|string',
        ];
    }
}