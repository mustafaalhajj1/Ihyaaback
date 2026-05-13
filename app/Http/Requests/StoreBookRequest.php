<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'publication_year' => 'required|integer|min:1800',
            'language'         => 'required|string|max:50',
            'authors'          => 'required|array|min:1',
            'authors.*'        => 'exists:authors,id', 
            'categories'       => 'required|array|min:1',
            'categories.*'     => 'exists:categories,id',
            'publishers'       => 'required|array|min:1',
            'publishers.*'     => 'exists:publishers,id',
            
        ];
    }
}