<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFairEditionPublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status'               => 'sometimes|string|max:50',
            'booth_number'         => 'nullable|string',
            'contractBooking_date' => 'sometimes|date',
            'attachments'          => 'nullable|string',
        ];
    }
}