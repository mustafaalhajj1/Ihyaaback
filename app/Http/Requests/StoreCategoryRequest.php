<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
{
    return true; // نتركها true لأن الميدل وير في الراوت هو من يفحص الصلاحية
}

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
            'icon_path'   => 'nullable|string', // يمكن لاحقاً تغييرها إلى image إذا كان رفع ملفات
        ];
    }
}