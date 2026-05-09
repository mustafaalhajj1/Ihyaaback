<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use App\Http\Requests\StoreEventBookingRequest;
use App\Http\Requests\UpdateEventBookingRequest;
use App\Http\Resources\EventBookingResource;
use Illuminate\Http\JsonResponse;

class EventBookingController extends Controller
{
    // عرض جميع الحجوزات (للمدير) أو يمكن تخصيصها للمستخدم الحالي
    public function index()
    {
        $bookings = EventBooking::with(['user', 'event'])->get();
        return EventBookingResource::collection($bookings);
    }

    // إنشاء حجز جديد
    public function store(StoreEventBookingRequest $request): JsonResponse
    {
        // تحقق إضافي لضمان عدم تكرار الحجز لنفس المستخدم في نفس الفعالية
        $exists = EventBooking::where('user_id', auth()->id())
                              ->where('event_id', $request->event_id)
                              ->exists();

        if ($exists) {
            return response()->json(['message' => 'You have already booked this event'], 400);
        }

        $booking = EventBooking::create([
            'user_id'      => auth()->id(),
            'event_id'     => $request->event_id,
            'booking_date' => now(), // تخزين الوقت الحالي
        ]);

        return response()->json([
            'message' => 'Booking confirmed successfully',
            'data'    => new EventBookingResource($booking)
        ], 201);
    }

    // عرض تفاصيل حجز واحد
    public function show(EventBooking $eventBooking)
    {
        return new EventBookingResource($eventBooking->load(['user', 'event']));
    }

    // حذف/إلغاء الحجز (يسمح فقط لصاحب الحجز)
    public function destroy(EventBooking $eventBooking): JsonResponse
    {
        if ($eventBooking->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $eventBooking->delete();
        return response()->json(['message' => 'Booking cancelled successfully']);
    }
}