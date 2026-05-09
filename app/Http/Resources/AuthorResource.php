<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuthorResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'nationality'  => $this->nationality,
            'bio'          => $this->bio,
            'birth_date'   => $this->birth_date,
            'death_date'   => $this->death_date,
            'gender'       => $this->gender,
            'image'        => $this->image_path,
            
            // عرض الكتب المرتبطة بالمؤلف عند تحميلها
            'books'        => BookResource::collection($this->whenLoaded('books')),
            // عرض الفعاليات المرتبطة بالمؤلف
            'events'       => $this->whenLoaded('events'), 
        ];
    }
}