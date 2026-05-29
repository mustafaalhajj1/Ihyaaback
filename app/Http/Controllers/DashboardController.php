<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Booth;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /* 
    1. جلب الإحصائيات العامة والتقارير الذكية المتقدمة للوحة التحكم (الرئيسية)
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

        // --- ثانياً: التقارير الذكية المتقدمة عبر الـ Collections ---

        // 1. تقرير الكتب الأعلى تقييماً (🔥 تم التعديل ليتطابق مع حقل rating_value الجديد)
        $topRatedBooks = Book::with(['publishers', 'bookRatings']) 
            ->get()
            ->map(function ($book) {
                // حساب المتوسط بناءً على حقل rating_value المعتمد في المايغريشن والموديل
                $avgRating = $book->bookRatings->avg('rating_value') ?? 0;
                
                // جلب اسم أول دار نشر مرتبطة بالكتاب من علاقة الـ belongsToMany عندك
                $firstPublisher = $book->publishers->first();
                $publisherName = $firstPublisher ? ($firstPublisher->arabic_name ?? $firstPublisher->name) : 'غير محدد';

                return [
                    'id'             => $book->id,
                    'title'          => $book->title,
                    'publisher_name' => $publisherName, 
                    'average_rating' => round($avgRating, 1)
                ];
            })
            ->sortByDesc('average_rating')
            ->take(5)
            ->values();

        // 2. دور النشر الأكثر نشاطاً
        $mostActivePublishers = Publisher::withCount('books') 
            ->orderBy('books_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($publisher) {
                return [
                    'id'             => $publisher->id,
                    'publisher_name' => $publisher->arabic_name ?? $publisher->name, 
                    'email'          => $publisher->email,
                    'total_books'    => $publisher->books_count
                ];
            });

        // 3. الفعاليات الأعلى تقييماً مع تقرير المقاعد المحجوزة والمتبقية
        $topRatedEvents = Event::with(['ratings', 'bookings']) 
            ->get()
            ->map(function ($event) {
                // تعديل حقل التقييم هنا أيضاً ليكون rating_value في حال توحيد الجداول
                $avgRating = $event->ratings->avg('rating_value') ?? $event->ratings->avg('rating') ?? 0;
                
                // حسابات المقاعد ديناميكياً بناءً على حقل num_of_seats الموجود بجدولك
                $totalSeats = $event->num_of_seats ?? 100; 
                $reservedSeats = $event->bookings->count(); 
                $remainingSeats = max(0, $totalSeats - $reservedSeats); 

                return [
                    'id'              => $event->id,
                    'title'           => $event->title,
                    'type'            => $event->type ?? 'متنوعة', 
                    'average_rating'  => round($avgRating, 1),
                    'seats_report'    => [ 
                        'total_seats'     => $totalSeats,      
                        'reserved_seats'  => $reservedSeats,
                        'remaining_seats' => $remainingSeats,  
                        'is_full'         => $remainingSeats === 0
                    ]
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
                    'total_publishers' => Publisher::count(), 
                    'total_visitors'   => User::where('role_id', 3)->count(), 
                    'total_events'     => Event::count(),
                    'total_bookings'   => EventBooking::count(),
                ],
                'booths_summary' => [
                    'total'          => $totalBooths,
                    'reserved'       => $reservedBooths,
                    'available'      => $availableBooths,
                    'occupancy_rate' => $totalBooths > 0 ? round(($reservedBooths / $totalBooths) * 100, 2) . '%' : '0%'
                ],
                'latest_activities' => $latestBookings,
                
                'reports' => [
                    'top_rated_books'        => $topRatedBooks,
                    'most_active_publishers' => $mostActivePublishers,
                    'top_rated_events'       => $topRatedEvents 
                ]
            ]
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /*
    2. عرض طلبات الأجنحة المحجوزة في المعرض بانتظار المراجعة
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
        ], 200, [], JSON_UNESCAPED_UNICODE);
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
            'publisher_id' => 'required_if:target_type,booth|integer|exists:publishers,id' 
        ]);

        if ($request->target_type === 'upgrade') {
            $user = User::findOrFail($request->target_id);
            
            if ($request->action === 'approve') {
                $user->update(['role_id' => 2]); 
                $message = "تمت الموافقة على ترقية حساب المستخدم {$user->name} إلى ناشر بنجاح.";
            } else {
                $message = "تم رفض طلب ترقية حساب المستخدم.";
            }
        }

        if ($request->target_type === 'booth') {
            $booth = Booth::findOrFail($request->target_id);

            if ($request->action === 'approve') {
                $booth->update([
                    'publisher_id' => $request->publisher_id
                ]);
                $message = "تم تأكيد وتثبيت تخصيص الجناح رقم {$booth->booth_number} لدار النشر بنجاح.";
            } else {
                $booth->update([
                    'publisher_id' => null
                ]);
                $message = "تم إلغاء حجز الجناح وإعادته للحالة شاغر ومتاح للجميع.";
            }
        }

        return response()->json([
            'status'  => true,
            'message' => $message
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}