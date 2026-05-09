<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookCommentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'book_id' => 'required|exists:books,id',
            'content' => 'required|string|min:2|max:1000',
        ];
    }
}