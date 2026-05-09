<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBoothRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'location_description' => 'sometimes|string|max:1000',
            'publisher_id'         => 'sometimes|exists:publishers,id',
            'edition_id'           => 'sometimes|exists:fair_editions,id',
            'hall_id'              => 'sometimes|integer',
        ];
    }
}