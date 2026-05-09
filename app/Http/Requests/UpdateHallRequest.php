<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHallRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'                 => 'sometimes|string|max:255|unique:halls,name,' . $this->hall->id,
            'Location_description' => 'sometimes|string|max:1000',
        ];
    }
}