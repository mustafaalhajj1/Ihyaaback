<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePublisherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $publisherId = $this->route('publisher'); // جلب الـ ID من الرابط

        return [
            'arabic_name'    => 'sometimes|string|max:255',
            'english_name'   => 'sometimes|string|max:255',
            'description'    => 'nullable|string',
            'license_number' => "sometimes|string|unique:publishers,license_number,$publisherId",
            'email'          => "sometimes|email|unique:publishers,email,$publisherId",
        ];
    }
}