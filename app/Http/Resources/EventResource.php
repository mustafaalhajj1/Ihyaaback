<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'event_date'     => $this->date,
            'event_time'     => $this->time,
            'hall'           => $this->hall_name,
            'seats'          => [
                'total'      => $this->num_of_seats,
                // استخدمنا ?? 0 لتجنب الإيرور إذا كان الحقل غير موجود لحظة الإضافة
                'available'  => $this->num_of_seats - ($this->bookings_count ?? 0),
            ],
            
            // تحميل العلاقات بشكل آمن (فقط إذا تم استدعاؤها)
            'organizer'      => new UserResource($this->whenLoaded('organizer')), 
            'authors'        => AuthorResource::collection($this->whenLoaded('authors')),
            'edition'        => new FairEditionResource($this->whenLoaded('fairEdition')),
            
            // حساب التقييمات بطريقة لا تكسر الكود
            'ratings_avg'    => $this->ratings_avg ?? 0,
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}