<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Booth;
use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * 1. جلب الإحصائيات العامة والتقارير الذكية المتقدمة للوحة التحكم (الرئيسية)
     */
    public function index(): JsonResponse
    {
        // --- أولاً: الإحصائيات التقليدية والمؤشرات السريعة ---
        $totalBooths = Booth::count();
        $reservedBooths = Booth::whereNotNull('publisher_id')->count();
        $availableBooths = Booth::whereNull('publisher_id')->count();

        // جلب أحدث 5 حجوزات تمت في المعرض
        $latestBookings = EventBooking::with(['user', 'event'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get()
            ->map(function ($booking) {
                return [
                    'id'          => $booking->id,
                    'visitor'     => $booking->user->name ?? 'غير معروف',
                    'event_title' => $booking->event->title ?? 'فعالية ملغاة',
                    'booked_at'   => $booking->created_at ? $booking->created_at->isoFormat('Y-m-d') : 'منذ فترة'
                ];
            });

        // --- ثانياً: التقارير الذكية المتقدمة عبر الـ Collections (آمنة من أخطاء الـ SQL) ---

        // 1. تقرير الكتب الأعلى تقييماً
        $topRatedBooks = Book::with(['publishers', 'bookRatings'])
            ->get()
            ->map(function ($book) {
                $avgRating = $book->bookRatings->avg('rating') ?? $book->bookRatings->avg('rate') ?? 0;
                return [
                    'id'             => $book->id,
                    'title'          => $book->title,
                    'publisher_name' => $book->publishers->first()->arabic_name ?? 'غير محدد', 
                    'average_rating' => round($avgRating, 1)
                ];
            })
            ->sortByDesc('average_rating')
            ->take(5)
            ->values();

        // 2. الناشرون الأكثر نشاطاً
        $mostActivePublishers = User::where('role_id', 2)
            ->withCount('books') 
            ->orderBy('books_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($publisher) {
                return [
                    'id'             => $publisher->id,
                    'publisher_name' => $publisher->name, 
                    'email'          => $publisher->email,
                    'total_books'    => $publisher->books_count
                ];
            });

        // 3. الفعاليات الأعلى تقييماً
        $topRatedEvents = Event::with('ratings')
            ->get()
            ->map(function ($event) {
                $avgRating = $event->ratings->avg('rating') ?? $event->ratings->avg('rate') ?? 0;
                return [
                    'id'             => $event->id,
                    'title'          => $event->title,
                    'type'           => $event->type ?? 'متنوعة', 
                    'average_rating' => round($avgRating, 1)
                ];
            })
            ->sortByDesc('average_rating')
            ->take(5)
            ->values();

        // --- ثالثاً: دمج البيانات وإرسال الرد الموحد ---
        return response()->json([
            'status' => true,
            'data' => [
                'counters' => [
                    'total_books'      => Book::count(),
                    'total_publishers' => User::where('role_id', 2)->count(),
                    'total_visitors'   => User::where('role_id', 3)->count(),
                    'total_events'     => Event::count(),
                    'total_bookings'   => EventBooking::count(),
                ],
                'booths_summary' => [
                    'total'     => $totalBooths,
                    'reserved'  => $reservedBooths,
                    'available' => $availableBooths,
                    'occupancy_rate' => $totalBooths > 0 ? round(($reservedBooths / $totalBooths) * 100, 2) . '%' : '0%'
                ],
                'latest_activities' => $latestBookings,
                
                'reports' => [
                    'top_rated_books'        => $topRatedBooks,
                    'most_active_publishers' => $mostActivePublishers,
                    'top_rated_events'       => $topRatedEvents
                ]
            ]
        ], 200);
    }

    /**
     * 2. عرض طلبات الأجنحة المحجوزة في المعرض بانتظار المراجعة
     */
    public function pendingRequests(): JsonResponse
    {
        $pendingPublishers = []; 

        $pendingBooths = Booth::whereNotNull('publisher_id')
            ->with('publisher') 
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'pending_publishers_upgrades' => $pendingPublishers,
                'pending_booth_reservations'  => $pendingBooths
            ]
        ], 200);
    }

    /**
     * 3. اتخاذ إجراء (ترقية مستخدم أو الموافقة/إلغاء حجز جناح وتثبيته لدار النشر)
     */
    public function handleRequest(Request $request): JsonResponse
    {
        $request->validate([
            'target_type'  => 'required|in:upgrade,booth', 
            'target_id'    => 'required|integer',          
            'action'       => 'required|in:approve,reject',
            'publisher_id' => 'required_if:target_type,booth|integer|exists:users,id' // التحقق من وجود الناشر إذا كان المستهدف جناحاً
        ]);

        // معالجة ترقية الحساب
        if ($request->target_type === 'upgrade') {
            $user = User::findOrFail($request->target_id);
            
            if ($request->action === 'approve') {
                $user->update(['role_id' => 2]); 
                $message = "تمت الموافقة على ترقية حساب المستخدم {$user->name} إلى ناشر بنجاح.";
            } else {
                $message = "تم رفض طلب ترقية حساب المستخدم.";
            }
        }

        // معالجة الجناح (تثبيت الحجز الفعلي لدار النشر أو تفريغه)
        if ($request->target_type === 'booth') {
            $booth = Booth::findOrFail($request->target_id);

            if ($request->action === 'approve') {
                // التعديل: ربط وتثبيت المعرف الخاص بالناشر (دار النشر) بالجناح مباشرة في قاعدة البيانات
                $booth->update([
                    'publisher_id' => $request->publisher_id
                ]);
                $message = "تم تأكيد وتثبيت تخصيص الجناح رقم {$booth->id} لدار النشر بنجاح.";
            } else {
                // في حال الرفض يتم تصفير الحقل ليعود الجناح متاحاً
                $booth->update([
                    'publisher_id' => null
                ]);
                $message = "تم إلغاء حجز الجناح وإعادته للحالة شاغر ومتاح للجميع.";
            }
        }

        return response()->json([
            'status'  => true,
            'message' => $message
        ], 200);
    }
}