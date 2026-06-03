<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class EventResource extends JsonResource
{
    public function toArray($request)
    {
        $totalSeats    = $this->num_of_seats ?? 100;
        $reservedSeats = $this->bookings_count ?? ($this->bookings ? $this->bookings->count() : 0);
        $remainingSeats = max(0, $totalSeats - $reservedSeats);

        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,

            // ✅ type — يطلبه Schedule.jsx لعرض نوع الفعالية ولونها
            'type'        => $this->type,

            'event_date'  => $this->date  ? Carbon::parse($this->date)->format('Y-m-d')  : null,
            'event_time'  => $this->time  ? Carbon::parse($this->time)->format('H:i:s')  : null,

            // ✅ hall — يُرجع النص المباشر (hall_name من الجدول)
            'hall'        => $this->hall_name,

            'seats' => [
                'total'     => $totalSeats,
                'available' => $remainingSeats,
            ],

            'seats_report' => [
                'total_seats'     => $totalSeats,
                'reserved_seats'  => $reservedSeats,
                'remaining_seats' => $remainingSeats,
                'is_full'         => $remainingSeats === 0,
            ],

            'authors'        => AuthorResource::collection($this->whenLoaded('authors')),
            'organizer'      => new UserResource($this->whenLoaded('organizer')),
            'edition'        => new FairEditionResource($this->whenLoaded('fairEdition')),

            // ✅ ratings_avg — يطلبه Schedule.jsx
            'ratings_avg'    => round((float)($this->ratings_avg ?? 0), 1),
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}