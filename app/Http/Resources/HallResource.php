<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HallResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'hall_name'      => $this->name,
            'description'    => $this->Location_description,
            // عرض عدد الأجنحة والفعاليات في هذه القاعة
            'total_booths'   => $this->whenCounted('booths'),
            'total_events'   => $this->whenCounted('events'),
        ];
    }
}