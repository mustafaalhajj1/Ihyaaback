<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRating;
use App\Http\Requests\StoreEventRatingRequest;
use App\Http\Resources\EventRatingResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventRatingController extends Controller
{
    /**
     * 1. عرض التقييمات الفردية: [🔓 متاح للجميع - زوار ومسجلين]
     * رؤية تفاصيل الأصوات والتعليقات عليها علناً.
     */
    public function index()
    {
        $ratings = EventRating::with(['user', 'event'])->get();
        return EventRatingResource::collection($ratings);
    }

    /**
     * 2. عرض متوسط التقييمات لكل فعالية: [🔓 متاح للجميع - زوار ومسجلين وإدارة]
     * تصفح مستوى نجاح وإقبال الأنشطة متاح للكل بدون أي قيود.
     */
    public function averageRatings(): JsonResponse
    {
        // جلب الفعاليات مع حساب متوسط التقييم (rating_value) وإجمالي عدد المقيمين
        $eventsAverage = Event::withCount('ratings')
            ->withAvg('ratings', 'rating_value')
            ->get()
            ->map(function ($event) {
                return [
                    'event_id'       => $event->id,
                    'event_title'    => $event->title,
                    'total_ratings'  => $event->ratings_count,
                    'average_rating' => $event->ratings_avg_rating_value ? round($event->ratings_avg_rating_value, 1) : 0
                ];
            });

        return response()->json([
            'status' => true,
            'data'   => $eventsAverage
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 3. إضافة أو تحديث التقييم: [🔒 محمي للمسجلين فقط]
     * صوت واحد فقط لكل مستخدم مسجل يملك توكن حية ونشطة.
     */
    public function store(StoreEventRatingRequest $request): JsonResponse
    {
        // 🛡️ حماية برمجية إضافية: منع الزوار وغير المسجلين فوراً من الإدخال
        if (!auth()->check()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، يجب عليك تسجيل الدخول أولاً لتتمكن من تقييم الفعاليات والندوات.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        // قاعدة الملكية المطلقة لمنع تكرار تقييم الفعالية من نفس الحساب
        $rating = EventRating::updateOrCreate(
            [
                'user_id'  => auth()->id(), 
                'event_id' => $request->event_id,
            ],
            [
                'rating_value' => $request->rating_value,
            ]
        );

        return response()->json([
            'status'  => true,
            'message' => 'تم تسجيل تقييمك للفعالية بنجاح.',
            'data'    => new EventRatingResource($rating)
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 4. الحذف: [🔒 صاحب التقييم الشخصي فقط]
     */
    public function destroy(EventRating $eventRating): JsonResponse
    {
        // التحقق من أن المستخدم يحذف تقييمه الشخصي فقط لضمان النزاهة
        if ($eventRating->user_id != auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لا يمكن حذف تقييم الفعالية إلا من قبل صاحبه لضمان شفافية النتائج.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        $eventRating->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف تقييمك بنجاح.'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}