<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFairEditionPublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'edition_id'           => 'required|exists:fair_editions,id',
            'publisher_id'         => 'required|exists:publishers,id',
            'fair_edition_id'      => 'required|exists:fair_editions,id',
            'status'               => 'nullable|string|max:50',
            'contractBooking_date' => 'required|date',
            'attachments'          => 'nullable|string',
            'booth_number'         => 'nullable|string',
        ];
    }
}