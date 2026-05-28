<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use App\Models\Event;
use App\Http\Requests\StoreEventBookingRequest;
use App\Http\Resources\EventBookingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventBookingController extends Controller
{
    /*
     * عرض الحجوزات (Index):
     * - الأدمن يرى كل حجوزات المعرض مع إمكانية البحث والفلترة.
     * - المستخدم/الزائر الذي يملك Token يرى حجوزاته الشخصية فقط.
     */
    public function index(Request $request)
    {
        // جلب المستخدم الحالي المصادق عليه عبر الـ Token
        $user = auth()->user();

        // حماية إضافية إذا لم يكن الـ Middleware مفعلاً على المسار
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، ليس لديك صلاحية للوصول، يرجى تسجيل الدخول أولاً.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $user = $user->load('role');
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // 1. التحقق مما إذا كان المستخدم أدمن
        if ($userRoleName === 'admin') {
            
            $query = EventBooking::with(['user', 'event']);

            // أ) البحث باسم المستخدم الذكي (يتجاهل الهمزات وأشكال الألف)
            $query->when($request->user_name, function ($q, $userName) {
                $q->whereHas('user', function ($inner) use ($userName) {
                    $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $userName);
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

            // الترتيب والترقيم (Pagination)
            $bookings = $query->orderBy('id', 'desc')->paginate(15);

            return response()->json(
                EventBookingResource::collection($bookings)->response()->getData(true),
                200,
                [],
                JSON_UNESCAPED_UNICODE
            );
            
        } else {
            
            // 2. الزائر أو المستخدم العادي صاحب الـ Token يرى حجوزاته الشخصية فقط
            $bookings = EventBooking::where('user_id', $user->id)
                                    ->with(['user', 'event'])
                                    ->orderBy('id', 'desc')
                                    ->get();

            return EventBookingResource::collection($bookings)
                                        ->additional(['status' => true])
                                        ->response()
                                        ->setStatusCode(200)
                                        ->withHeaders(['Content-Type' => 'application/json; charset=utf-8'])
                                        ->setEncodingOptions(JSON_UNESCAPED_UNICODE);
        }
    }

    /*
     * إنشاء حجز جديد مع التحقق من السعة ومنع تعارض المواعيد الزمنية.
     */
    public function store(StoreEventBookingRequest $request): JsonResponse
    {
        $user = auth()->user();

        // 1. حظر المستخدم إذا لم يكن لديه Token صالح
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، ليس لديك صلاحية لإتمام الحجز، يجب تسجيل الدخول أولاً.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $userId = $user->id;
        $event = Event::findOrFail($request->event_id);

        // 2. التحقق من عدم تكرار حجز نفس الفعالية لنفس المستخدم
        $alreadyBooked = EventBooking::where('user_id', $userId)
                                    ->where('event_id', $request->event_id)
                                    ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'لقد قمت بحجز مقعد في هذه الفعالية مسبقاً.'
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }

        // 3. فحص التداخل الزمني المعدل والمطابق لحقول الموديل (date و time) لمنع خطأ الـ 500
        $isOverlapping = EventBooking::where('user_id', $userId)
            ->whereHas('event', function ($query) use ($event) {
                $query->where('date', $event->date)
                      ->where('time', $event->time);
            })->exists();

        if ($isOverlapping) {
            return response()->json([
                'message' => 'لديك فعالية محجوزة بنفس الوقت والتاريخ.'
            ], 422, [], JSON_UNESCAPED_UNICODE); 
        }

        // 4. التحقق من الطاقة الاستيعابية وسعة المقاعد في القاعة
        $currentBookingsCount = EventBooking::where('event_id', $request->event_id)->count();

        if ($currentBookingsCount >= $event->num_of_seats) {
            return response()->json([
                'message' => 'عذراً، الفعالية مكتملة العدد بالكامل، لا توجد مقاعد شاغرة حالياً.'
            ], 400, [], JSON_UNESCAPED_UNICODE);
        }

        // 5. إنشاء الحجز وتثبيته في قاعدة البيانات
        $booking = EventBooking::create([
            'user_id'      => $userId,
            'event_id'     => $request->event_id,
            'booking_date' => now(),
        ]);

        return response()->json([
            'message' => 'تم تأكيد حجزك بنجاح، ننتظرك في الفعالية!',
            'data'    => new EventBookingResource($booking)
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /*
     * عرض تفاصيل حجز محدد (Show).
     */
    public function show(EventBooking $eventBooking)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'عذراً، يجب تسجيل الدخول أولاً.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $user = $user->load('role');
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // الأدمن يرى أي حجز، أما الزائر فيرى حجزه الشخصي فقط
        if ($userRoleName !== 'admin' && $eventBooking->user_id !== $user->id) {
            return response()->json([
                'message' => 'غير مصرح لك برؤية هذا الحجز.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        return (new EventBookingResource($eventBooking->load(['user', 'event'])))
                ->response()
                ->setEncodingOptions(JSON_UNESCAPED_UNICODE);
    }

  /*
     * إلغاء الحجز (Destroy): متاح لصاحب الحجز وللأدمن أيضاً.
     */
    public function destroy(EventBooking $eventBooking): JsonResponse
    {
        $user = auth()->user();

        // 1. التحقق من تسجيل الدخول
        if (!$user) {
            return response()->json([
                'message' => 'عذراً، يجب تسجيل الدخول أولاً.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        // جلب دور المستخدم الحالي
        $user = $user->load('role');
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // 2. السماح بالحذف إذا كان المستخدم هو صاحب الحجز أو إذا كان أدمن (Admin)
        // إذا لم يكن كلاهما، يتم حظره
        if ($userRoleName !== 'admin' && $eventBooking->user_id !== $user->id) {
            return response()->json([
                'message' => 'عذراً، لا يمكنك إلغاء حجز لا يخصك.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        // 3. تنفيذ الحذف
        $eventBooking->delete();

        return response()->json([
            'message' => 'تم إلغاء الحجز بنجاح وعاد المقعد شاغراً.'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}