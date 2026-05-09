<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'content'        => $this->message,
            'sent_at'        => $this->date,
            'current_status' => $this->status, // مثال: read, unread
            'user_info'      => [
                'user_id'   => $this->user_id,
                'user_name' => $this->user ? $this->user->name : 'Unknown',
            ],
        ];
    }
}