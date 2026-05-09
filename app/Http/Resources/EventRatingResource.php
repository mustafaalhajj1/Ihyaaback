<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventRatingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'rating'       => (int) $this->rating_value,
            'rated_at'     => $this->created_at,
            'user'         => [
                'id'   => $this->user_id,
                'name' => $this->user ? $this->user->name : 'Unknown',
            ],
            'event'        => [
                'id'    => $this->event_id,
                'title' => $this->event ? $this->event->title : 'Event Deleted',
            ],
        ];
    }
}