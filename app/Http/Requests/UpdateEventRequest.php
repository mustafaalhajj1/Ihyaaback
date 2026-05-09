<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'        => 'sometimes|string|max:255',
            'description'  => 'nullable|string',
            'date'         => 'sometimes|date',
            'time'         => 'sometimes',
            'num_of_seats' => 'sometimes|integer|min:1',
            'edition_id'   => 'sometimes|exists:fair_editions,id',
        ];
    }
}