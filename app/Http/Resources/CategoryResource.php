<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'icon'        => $this->icon_path,
            
            // تحميل الكتب التابعة لهذه الفئة فقط عند الطلب
            'books_count' => $this->whenCounted('books'),
            'books'       => BookResource::collection($this->whenLoaded('books')),
        ];
    }
}