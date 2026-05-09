<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book_details' => [
                'id'    => $this->book->id,
                'title' => $this->book->title,
                'price' => $this->book->price,
                'image' => $this->book->image_url,
            ],
            'added_at' => $this->created_at ? $this->created_at->format('Y-m-d') : null,
        ];
    }
}