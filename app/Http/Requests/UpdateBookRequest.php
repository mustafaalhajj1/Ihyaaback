<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'sometimes|string|max:255',
            'description'      => 'nullable|string',
            'publication_year' => 'sometimes|integer',
            'language'         => 'sometimes|string|max:50',
            'authors'          => 'sometimes|array',
            'authors.*'        => 'exists:authors,id',
            'categories'       => 'sometimes|array',
            'categories.*'     => 'exists:categories,id',
            'publishers'       => 'sometimes|array',
            'publishers.*'     => 'exists:publishers,id',
        ];
    }
}