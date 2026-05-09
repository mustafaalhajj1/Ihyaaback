<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'arabic_name'    => 'required|string|max:255',
            'english_name'   => 'required|string|max:255',
            'description'    => 'nullable|string',
            'license_number' => 'required|string|unique:publishers,license_number',
            'email'          => 'required|email|unique:publishers,email',
        ];
    }
}