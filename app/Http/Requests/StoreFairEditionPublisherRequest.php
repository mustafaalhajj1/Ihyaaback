<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFairEditionPublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

   public function rules(): array
{
    return [
        // تأكدي من استخدام fair_edition_id وليس edition_id
        'fair_edition_id'      => 'required|exists:fair_editions,id',
        'publisher_id'         => 'required|exists:publishers,id',
        'contractBooking_date' => 'required|date',
        'booth_id'             => 'nullable|exists:booths,id',
        'booth_number'         => 'nullable|string',
        'status'               => 'nullable|string|in:pending,approved,rejected',
        'attachments'          => 'nullable|string',
    ];
}
}