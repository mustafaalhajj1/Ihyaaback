<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PublisherResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'arabic_name'    => $this->arabic_name,
            'english_name'   => $this->english_name,
            'description'    => $this->description,
            'license_number' => $this->license_number,
            'email'          => $this->email,
            
            // 🔥 الحقل الجديد والمباشر: يحسب ويعود بإجمالي عدد كتب دار النشر بالملّي
            'total_books_count' => $this->books ? $this->books->count() : 0,

            // تحميل الكتب المرتبطة بهذا الناشر إذا طلبت
            'books'          => BookResource::collection($this->whenLoaded('books')),
        ];
    }
}