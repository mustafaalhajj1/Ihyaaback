<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FairEditionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'period'           => [
                'start' => $this->start_date,
                'end'   => $this->end_date,
            ],
            'location'         => $this->location_details,
            'fair_theme'       => $this->theme,
            'current_status'   => $this->status,
            'map_link'         => $this->map_url,
            // عرض عدد الأجنحة والفعاليات كمعلومات إضافية
            'booths_count'     => $this->whenCounted('booths'),
            'events_count'     => $this->whenCounted('events'),
        ];
    }
}