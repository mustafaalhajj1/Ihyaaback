<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoothResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'location'             => $this->location_description,
            'hall_number'          => $this->hall_id,
            // عرض بيانات الناشر ودورة المعرض إذا تم طلبهم (Eager Loading)
            'publisher'            => new PublisherResource($this->whenLoaded('publisher')),
            'fair_edition'         => $this->fairEdition ? $this->fairEdition->edition_year : null,
        ];
    }
}