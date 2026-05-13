<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use App\Models\Event;
use App\Http\Requests\StoreEventBookingRequest;
use App\Http\Resources\EventBookingResource;
use Illuminate\Http\JsonResponse;

class EventBookingController extends Controller
{
    /**
     * عرض الحجوزات: 
     * - الأدمن يرى كل حجوزات المعرض.
     * - المستخدم العادي يرى حجوزاته الشخصية فقط.
     */
public function index()
{
    // 1. جلب المستخدم مع علاقة الدور
    $user = auth()->user()->load('role');

    // 2. التحقق من الحقل الصحيح 'role_name' كما هو مكتوب في المايغريشن
    if ($user->role && strtolower($user->role->role_name) === 'admin') {
        
        // إذا كان أدمن: يرى كل الحجوزات لكل الناس
        $bookings = EventBooking::with(['user', 'event'])->get();
        
    } else {
        
        // إذا كان مستخدم عادي أو ناشر: يرى حجوزاته الشخصية فقط
        $bookings = EventBooking::where('user_id', $user->id)
                                ->with(['user', 'event'])
                                ->get();
    }

    return EventBookingResource::collection($bookings);
}

    /**
     * إنشاء حجز جديد مع التحقق من السعة والمصداقية.
     */
    public function store(StoreEventBookingRequest $request): JsonResponse
    {
        // 1. جلب بيانات الفعالية للتأكد من سعة القاعة (num_of_seats)
        $event = Event::findOrFail($request->event_id);

        // 2. التحقق من عدم تكرار الحجز لنفس المستخدم في نفس الفعالية
        $alreadyBooked = EventBooking::where('user_id', auth()->id())
                            ->where('event_id', $request->event_id)
                            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'لقد قمت بحجز مقعد في هذه الفعالية مسبقاً.'
            ], 400);
        }

        // 3. حساب عدد الحجوزات الحالية لهذه الفعالية للتأكد من السعة
        $currentBookingsCount = EventBooking::where('event_id', $request->event_id)->count();

        // 4. شرط الأمان: التأكد من وجود مقاعد شاغرة في القاعة
        if ($currentBookingsCount >= $event->num_of_seats) {
            return response()->json([
                'message' => 'عذراً، الفعالية مكتملة العدد بالكامل، لا توجد مقاعد شاغرة حالياً.'
            ], 400);
        }

        // 5. إتمام عملية الحجز
        $booking = EventBooking::create([
            'user_id'      => auth()->id(), // المعرف يؤخذ من التوكن حصراً للأمان
            'event_id'     => $request->event_id,
            'booking_date' => now(),
        ]);

        return response()->json([
            'message' => 'تم تأكيد حجزك بنجاح، ننتظرك في الفعالية!',
            'data'    => new EventBookingResource($booking)
        ], 201);
    }

    /**
     * عرض تفاصيل حجز محدد.
     */
    public function show(EventBooking $eventBooking)
    {
        // تأمين: لا يمكن للمستخدم رؤية تفاصيل حجز غيره إلا إذا كان أدمن
        if (auth()->user()->role !== 'admin' && $eventBooking->user_id !== auth()->id()) {
            return response()->json(['message' => 'غير مصرح لك برؤية هذا الحجز.'], 403);
        }

        return new EventBookingResource($eventBooking->load(['user', 'event']));
    }

    /**
     * إلغاء الحجز: متاح لصاحب الحجز فقط.
     */
    public function destroy(EventBooking $eventBooking): JsonResponse
    {
        // شرط المصداقية: لا يحذف الحجز إلا صاحبه
        if ($eventBooking->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'عذراً، لا يمكنك إلغاء حجز لا يخصك.'
            ], 403);
        }

        $eventBooking->delete();

        return response()->json([
            'message' => 'تم إلغاء حجزك بنجاح.'
        ]);
    }
}