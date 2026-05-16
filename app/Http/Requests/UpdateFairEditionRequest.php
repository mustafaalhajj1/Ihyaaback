<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFairEditionRequest extends FormRequest
{
    public function authorize(): bool
    {
    // رجعيها true علطول لأن الـ Middleware هو المسؤول عن الفحص بالراوتس
    return true; 
    }

    public function rules(): array
    {
        return [
            'start_date'       => 'sometimes|date',
            'end_date'         => 'sometimes|date|after_or_equal:start_date',
            'location_details' => 'sometimes|string|max:500',
            'theme'            => 'sometimes|string|max:255',
            'status'           => 'sometimes|in:upcoming,active,finished',
            'map_url'          => 'sometimes|nullable|url',
        ];
    }
}