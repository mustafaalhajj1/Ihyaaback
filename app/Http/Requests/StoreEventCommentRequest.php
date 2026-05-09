<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventCommentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
            'content'  => 'required|string|min:1|max:1000',
        ];
    }
}