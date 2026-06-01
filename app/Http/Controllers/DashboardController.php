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
    /**
     * 1. جلب الإحصائيات العامة والتقارير الذكية المتقدمة للوحة التحكم (الرئيسية)
     * تلبي متطلبات البند (3)، البند (15)، والبند (16) من وثيقة التحليل لدعم اتخاذ القرار.
     */
    public function index(): JsonResponse
    {
        // --- أولاً: الإحصائيات التقليدية والمؤشرات السريعة ---
        $totalBooths = Booth::count();
        $reservedBooths = Booth::whereNotNull('publisher_id')->count();
        $availableBooths = Booth::whereNull('publisher_id')->count();

        // جلب أحدث 5 حجوزات تمت في المعرض (آخر الأنشطة الحية)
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

        // --- ثانياً: التقارير الذكية المتقدمة والتحليلات لدعم اتخاذ القرار ---

        // [تقرير 1 - البند 15 & 16]: الكتب الأعلى تقييماً والأكثر اهتماماً (Interactive Ranking)
        $topRatedBooks = Book::with(['publishers', 'bookRatings']) 
            ->get()
            ->map(function ($book) {
                $avgRating = $book->bookRatings->avg('rating_value') ?? 0;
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

        // [تقرير 2 - البند 3]: دور النشر الأكثر تفاعلاً ونشاطاً بناءً على مؤشرات الكتب والتفاعل الكلي
        $mostActivePublishers = Publisher::with(['books.bookRatings', 'books.bookComments'])
            ->get()
            ->map(function ($publisher) {
                // أ. مؤشر عدد الكتب المعروضة للدار
                $booksCount = $publisher->books->count();

                // ب. مؤشر مستوى التفاعل (إجمالي عدد التقييمات + إجمالي عدد التعليقات لكتب الدار)
                $ratingsCount = $publisher->books->sum(function($book) {
                    return $book->bookRatings->count();
                });

                $commentsCount = $publisher->books->sum(function($book) {
                    return $book->bookComments->count();
                });

                $totalInteraction = $ratingsCount + $commentsCount;

                return [
                    'id'                => $publisher->id,
                    'publisher_name'    => $publisher->arabic_name ?? $publisher->name, 
                    'email'             => $publisher->email,
                    'total_books'       => $booksCount, // مؤشر عدد الكتب المعروضة
                    'interaction_score' => $totalInteraction, // مؤشر مستوى التفاعل الكلي لقاعدة البيانات
                    'ratings_count'     => $ratingsCount,
                    'comments_count'    => $commentsCount
                ];
            })
            // ترتيب دور النشر تنازلياً من الأعلى تفاعلاً ونشاطاً إلى الأقل
            ->sortByDesc('interaction_score')
            ->take(5)
            ->values();

        // [تقرير 3 - البند 15 & 16]: الفعاليات الأعلى حضوراً وإقبالاً (حساب المقاعد المحجوزة والمتبقية ونسبة الامتلاء)
        $topRatedEvents = Event::with(['ratings', 'bookings']) 
            ->get()
            ->map(function ($event) {
                $avgRating = $event->ratings->avg('rating_value') ?? $event->ratings->avg('rating') ?? 0;
                $totalSeats = $event->num_of_seats ?? 100; 
                $reservedSeats = $event->bookings->count(); // عدد الحجوزات الفعلي (الحضور)
                $remainingSeats = max(0, $totalSeats - $reservedSeats); 

                return [
                    'id'              => $event->id,
                    'title'           => $event->title,
                    'type'            => $event->type ?? 'متنوعة', 
                    'average_rating'  => round($avgRating, 1),
                    'seats_report'    => [ 
                        'total_seats'     => $totalSeats,      
                        'reserved_seats'  => $reservedSeats,   // مؤشر عدد الحجوزات المطلوبة بالتحليل
                        'remaining_seats' => $remainingSeats,  
                        'is_full'         => $remainingSeats === 0 // يوضح للإدارة إذا كانت القاعة ممتلئة تماماً
                    ]
                ];
            })
            ->sortByDesc('seats_report.reserved_seats') // الترتيب حسب الأكثر حجزاً وإقبالاً جماهيرياً
            ->take(5)
            ->values();

        // --- ثالثاً: دمج البيانات وإرسال الرد الموحد بجودة عالية ودعم كامل للغة العربية ---
        return response()->json([
            'status' => true,
            'data' => [
                'counters' => [
                    'total_books'      => Book::count(),
                    'total_publishers' => Publisher::count(), 
                    'total_visitors'   => User::where('role_id', 3)->count(), // حساب عدد الزوار فقط (تقرير تحليل الزوار)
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

    /**
     * 2. عرض طلبات الأجنحة والترقيات بانتظار المراجعة (جدول طلبات الانتظار)
     */
    public function pendingRequests(): JsonResponse
    {
        $pendingPublishers = []; // مصفوفة جاهزة لطلبات ترقيات الحسابات العالقة مستقبلاً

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
     * 3. اتخاذ إجراء إداري (ترقية مستخدم أو الموافقة/إلغاء وتصفير حجز جناح)
     */
    public function handleRequest(Request $request): JsonResponse
    {
        $request->validate([
            'target_type'  => 'required|in:upgrade,booth', 
            'target_id'    => 'required|integer',          
            'action'       => 'required|in:approve,reject',
            'publisher_id' => 'required_if:target_type,booth|integer|exists:publishers,id' 
        ]);

        // التعامل مع طلبات ترقية حسابات الزوار إلى ناشرين
        if ($request->target_type === 'upgrade') {
            $user = User::findOrFail($request->target_id);
            
            if ($request->action === 'approve') {
                $user->update(['role_id' => 2]); // تغيير صلاحية الحساب إلى ناشر (Publisher)
                $message = "تمت الموافقة على ترقية حساب المستخدم {$user->name} إلى ناشر بنجاح.";
            } else {
                $message = "تم رفض طلب ترقية حساب المستخدم.";
            }
        }

        // التعامل مع طلبات تثبيت أو إلغاء حجز أجنحة المعرض
        if ($request->target_type === 'booth') {
            $booth = Booth::findOrFail($request->target_id);

            if ($request->action === 'approve') {
                $booth->update([
                    'publisher_id' => $request->publisher_id
                ]);
                $message = "تم تأكيد وتثبيت تخصيص الجناح رقم {$booth->booth_number} لدار النشر بنجاح.";
            } else {
                $booth->update([
                    'publisher_id' => null // تصفير الحقل ليعود الجناح متاحاً وشاغراً في النظام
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