<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookCommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'comment'      => $this->content,
            'created_at'   => $this->created_at,
            'user'         => [
                'id'   => $this->user_id,
                'name' => $this->user ? $this->user->name : 'Unknown',
            ],
            'book_id'      => $this->book_id,
        ];
    }
}