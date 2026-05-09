<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRatingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'book_id'      => 'required|exists:books,id',
            'rating_value' => 'required|integer|min:1|max:5',
        ];
    }
}