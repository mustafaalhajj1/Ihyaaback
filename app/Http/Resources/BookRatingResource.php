<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookRatingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'stars'        => $this->rating_value,
            'rated_at'     => $this->created_at,
            'user_name'    => $this->user ? $this->user->name : 'Unknown',
            'book_title'   => $this->book ? $this->book->title : 'Deleted Book',
        ];
    }
}