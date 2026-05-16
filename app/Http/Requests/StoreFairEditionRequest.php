<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFairEditionRequest extends FormRequest
{
    public function authorize(): bool
    {
    // رجعيها true علطول لأن الـ Middleware هو المسؤول عن الفحص بالراوتس
    return true; 
    }

    public function rules(): array
    {
        return [
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'location_details' => 'required|string|max:500',
            'theme'            => 'nullable|string|max:255',
            'status'           => 'required|in:upcoming,active,finished',
            'map_url'          => 'nullable|url',
        ];
    }
}