<?php

namespace App\Http\Controllers;

use App\Models\EventRating;
use App\Http\Requests\StoreEventRatingRequest;
use App\Http\Resources\EventRatingResource;
use Illuminate\Http\JsonResponse;

class EventRatingController extends Controller
{
    // 1. عرض التقييمات: متاح للجميع (زوار ومسجلين) لرؤية مدى نجاح الفعاليات
    public function index()
    {
        $ratings = EventRating::with(['user', 'event'])->get();
        return EventRatingResource::collection($ratings);
    }

    // 2. إضافة أو تحديث التقييم (متاح لكل مستخدم مسجل)
    // نستخدم updateOrCreate لضمان أن كل مستخدم له صوت واحد فقط لكل فعالية
    public function store(StoreEventRatingRequest $request): JsonResponse
    {
        $rating = EventRating::updateOrCreate(
            [
                'user_id'  => auth()->id(), // المعرف من التوكن
                'event_id' => $request->event_id,
            ],
            [
                'rating_value' => $request->rating_value,
                'created_at'   => now(),
            ]
        );

        return response()->json([
            'message' => 'تم تسجيل تقييمك للفعالية بنجاح',
            'data'    => new EventRatingResource($rating)
        ], 201);
    }

    // 3. الحذف: (صاحب التقييم فقط)
    // تم إلغاء صلاحية الأدمن هنا لضمان عدم التلاعب بنتائج تقييم الفعاليات
    public function destroy(EventRating $eventRating): JsonResponse
    {
        // التحقق: هل الشخص الذي يحاول الحذف هو نفسه صاحب التقييم؟
        if ($eventRating->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'عذراً، لا يمكن حذف تقييم الفعالية إلا من قبل صاحبه، حتى الإدارة لا تملك هذه الصلاحية لضمان شفافية النتائج.'
            ], 403);
        }

        $eventRating->delete();

        return response()->json([
            'message' => 'تم حذف تقييمك بنجاح'
        ]);
    }
}