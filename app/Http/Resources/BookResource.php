<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'               => $this->book_id ?? $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'publication_year' => $this->publication_year,
            'language'         => $this->language,
            
            // تحميل العلاقات فقط إذا تم طلبها (Eager Loaded)
            'authors'          => AuthorResource::collection($this->whenLoaded('authors')),
            'categories'       => CategoryResource::collection($this->whenLoaded('categories')),
            'publishers'       => PublisherResource::collection($this->whenLoaded('publishers')),
        ];
    }
}