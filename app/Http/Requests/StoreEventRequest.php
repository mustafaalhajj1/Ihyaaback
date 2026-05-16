<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'date'         => 'required|date|after_or_equal:today',
            'time'         => 'required', // يمكن إضافة format:H:i
            'hall_name'    => 'required|string',
            'num_of_seats' => 'required|integer|min:1',
            'user_id'      => 'required|exists:users,id', // منظم الفعالية
            'fair_edition_id'   => 'required|exists:fair_editions,id',
            'booth_id'     => 'nullable|exists:booths,id',
            'hall_id'      => 'required|exists:halls,id',
        ];
    }
}