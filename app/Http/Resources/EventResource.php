<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        // 🔥 حسابات تقرير المقاعد بناءً على حقول الموديل الخاصة بك
        $totalSeats = $this->num_of_seats ?? 100; // السعة الإجمالية من قاعدة البيانات
        $reservedSeats = $this->bookings_count ?? ($this->bookings ? $this->bookings->count() : 0);
        $remainingSeats = max(0, $totalSeats - $reservedSeats);

        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            
            // تنسيق التاريخ والوقت بشكل نظيف ومقروء
            'event_date'     => $this->date ? Carbon::parse($this->date)->format('Y-m-d') : null,
            'event_time'     => $this->time ? Carbon::parse($this->time)->format('H:i:s') : null,
            
            'hall'           => $this->hall_name,
            
            // المرفق القديم للمقاعد لضمان عدم كسر أي واجهة قديمة
            'seats'          => [
                'total'      => $totalSeats,
                'available'  => $remainingSeats,
            ],
            
            // 🔥 التعديل المتقدم الجديد: تقرير المقاعد الشامل المتوافق مع الداش بورد والبوستمان
            'seats_report'   => [
                'total_seats'     => $totalSeats,
                'reserved_seats'  => $reservedSeats,
                'remaining_seats' => $remainingSeats,
                'is_full'         => $remainingSeats === 0 // يعيد true إذا امتلأت القاعة بالكامل
            ],
            
            // تحميل العلاقات بشكل آمن (فقط إذا تم استدعاؤها بالـ Controller)
            'organizer'      => new UserResource($this->whenLoaded('organizer')), 
            'authors'        => AuthorResource::collection($this->whenLoaded('authors')),
            'edition'        => new FairEditionResource($this->whenLoaded('fairEdition')),
            
            // حساب التقييمات بطريقة لا تكسر الكود
            'ratings_avg'    => $this->ratings_avg ?? 0,
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}