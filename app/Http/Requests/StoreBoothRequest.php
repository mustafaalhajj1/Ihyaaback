<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBoothRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'location_description' => 'required|string|max:1000',
            'publisher_id'         => 'required|exists:publishers,id',
            'edition_id'           => 'required|exists:fair_editions,id',
            'hall_id'              => 'required|integer',
        ];
    }
}