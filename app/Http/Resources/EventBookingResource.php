<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'booking_date' => $this->booking_date,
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