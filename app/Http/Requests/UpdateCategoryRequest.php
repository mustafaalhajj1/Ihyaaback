<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
  public function authorize(): bool
{
    return true; 
}

public function rules(): array
{
    // جلب المعرف من الرابط
    $categoryId = $this->route('category'); 

    return [
        'name'        => "sometimes|string|max:100|unique:categories,name,$categoryId",
        'description' => 'nullable|string',
        'icon_path'   => 'nullable|string',
    ];
}
}