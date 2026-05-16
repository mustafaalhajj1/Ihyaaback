<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    public function toArray($request): array
{
    return [
        'id'         => $this->id,
        // بيانات المستخدم (الاسم والإيميل)
        'user_name'  => $this->user->name ?? 'N/A',
        'user_email' => $this->user->email ?? 'N/A',

        // بيانات الكتاب الذي أعجبه
        'book_title' => $this->book->title ?? 'N/A',
        
        // يمكنك إضافة سعر الكتاب أو تصنيفه إذا كان ذلك مفيداً للإحصائيات
        'category'   => $this->book->category->name ?? 'N/A',
    ];
}
}