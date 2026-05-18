<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use App\Models\Event;
use App\Http\Requests\StoreEventBookingRequest;
use App\Http\Resources\EventBookingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventBookingController extends Controller
{
    /*
     * عرض الحجوزات: 
     * - الأدمن يرى كل حجوزات المعرض مع إمكانية البحث والفلترة.
     * - المستخدم العادي يرى حجوزاته الشخصية فقط (بدون فلاتر بحث).
     */
    public function index(Request $request)
    {
        // 1. جلب المستخدم الحالي مع علاقة الدور لضمان الأنواع
        $user = auth()->user()->load('role');
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // 2. التحقق مما إذا كان المستخدم أدمن
        if ($userRoleName === 'admin') {
            
            // بناء استعلام البحث للأدمن مع تحميل العلاقات مسبقاً (Eager Loading)
            $query = EventBooking::with(['user', 'event']);

            // أ) البحث باسم المستخدم الذكي (يتجاهل الهمزات وأشكال الألف)
            $query->when($request->user_name, function ($q, $userName) {
                
                // دالة تسوية النص: تحويل الاسم الممرر إلى صيغة تعبر عن كل أشكال الألف
                // سنقوم باستبدال أي شكل من أشكال الألف بـ علامة % كجوكر للبحث أو استخدام نظام الاستبدال بـ SQL
                $q->whereHas('user', function ($inner) use ($userName) {
                    
                    // نقوم بتهيئة الكلمة برمجياً لاستبدال الحروف المتشابهة
                    $cleanedName = $userName;
                    
                    // استبدال كل أشكال الألف في الكلمة المدخلة بعلامة (_) لتشمل أي حرف مكانها، أو تعويضها بـ REGEXP
                    // الطريقة الأقوى والأسهل في MySQL لضمان جلب (أ ا إ آ) هي استخدام REGEXP (التعابير النمطية)
                    $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $cleanedName);
                    $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
                    $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

                    $inner->where('name', 'REGEXP', $regexPattern);
                });
            });

            // ب) الفلترة حسب رقم الفعالية (Event ID)
            $query->when($request->event_id, function ($q, $eventId) {
                $q->where('event_id', $eventId);
            });

            // ج) الفلترة حسب تاريخ الحجز (Booking Date)
            $query->when($request->booking_date, function ($q, $bookingDate) {
                $q->whereDate('booking_date', $bookingDate);
            });

            // الترتيب والترقيم (Pagination) لسرعة لوحة التحكم والأداء
            $bookings = $query->orderBy('id', 'desc')->paginate(15);

            // إرجاع البيانات للأدمن مع بيانات الـ Pagination كاملة
            return EventBookingResource::collection($bookings)->response()->getData(true);
            
        } else {
            
            // إذا كان مستخدم عادي أو ناشر: يُمنع من استخدام فلاتر البحث ويرى حجوزاته الشخصية فقط
            $bookings = EventBooking::where('user_id', $user->id)
                                    ->with(['user', 'event'])
                                    ->orderBy('id', 'desc')
                                    ->get();

            return EventBookingResource::collection($bookings);
        }
    }

    /*
     * إنشاء حجز جديد مع التحقق من السعة والمصداقية.
     */
    public function store(StoreEventBookingRequest $request): JsonResponse
    {
        $event = Event::findOrFail($request->event_id);

        $alreadyBooked = EventBooking::where('user_id', auth()->id())
                                    ->where('event_id', $request->event_id)
                                    ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'لقد قمت بحجز مقعد في هذه الفعالية مسبقاً.'
            ], 400);
        }

        $currentBookingsCount = EventBooking::where('event_id', $request->event_id)->count();

        if ($currentBookingsCount >= $event->num_of_seats) {
            return response()->json([
                'message' => 'عذراً، الفعالية مكتملة العدد بالكامل، لا توجد مقاعد شاغرة حالياً.'
            ], 400);
        }

        $booking = EventBooking::create([
            'user_id'      => auth()->id(),
            'event_id'     => $request->event_id,
            'booking_date' => now(),
        ]);

        return response()->json([
            'message' => 'تم تأكيد حجزك بنجاح، ننتظرك في الفعالية!',
            'data'    => new EventBookingResource($booking)
        ], 201);
    }

    /*
     * عرض تفاصيل حجز محدد.
     */
    public function show(EventBooking $eventBooking)
    {
        $user = auth()->user()->load('role');
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        if ($userRoleName !== 'admin' && $eventBooking->user_id !== auth()->id()) {
            return response()->json(['message' => 'غير مصرح لك برؤية هذا الحجز.'], 403);
        }

        return new EventBookingResource($eventBooking->load(['user', 'event']));
    }

    /*
     * إلغاء الحجز: متاح لصاحب الحجز فقط.
     */
    public function destroy(EventBooking $eventBooking): JsonResponse
    {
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