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
        
        // 1. عرض بيانات الناشر بالكامل إذا تم تحميلها (طريقة ممتازة)
        'publisher'            => new PublisherResource($this->whenLoaded('publisher')),
        
        // 2. تعديل بسيط هنا لضمان عدم حدوث Error 500 إذا كانت العلاقة فارغة
        'fair_edition_year'    => optional($this->fairEdition)->edition_year ?? 'غير محدد',
    ];
}
}