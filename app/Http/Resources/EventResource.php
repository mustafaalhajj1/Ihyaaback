<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'event_date'   => $this->date,
            'event_time'   => $this->time,
            'hall'         => $this->hall_name,
            'seats'        => [
                'total'     => $this->num_of_seats,
                'available' => $this->num_of_seats - $this->bookings_count, // حساب المقاعد المتبقية
            ],
            
            // تحميل العلاقات عند الطلب
            'organizer'    => new UserResource($this->whenLoaded('organizer')), 
            'authors'      => AuthorResource::collection($this->whenLoaded('authors')),
            'edition'      => $this->whenLoaded('fairEdition'),
            
            // إحصائيات سريعة
            'ratings_avg'  => $this->ratings()->avg('rating') ?? 0,
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}