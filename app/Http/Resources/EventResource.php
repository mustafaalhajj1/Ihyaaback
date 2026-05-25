<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            
            // 🔥 التعديل هنا: تنسيق التاريخ والوقت بشكل نظيف ومقروء
            'event_date'     => $this->date ? Carbon::parse($this->date)->format('Y-m-d') : null,
            'event_time'     => $this->time ? Carbon::parse($this->time)->format('H:i:s') : null,
            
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