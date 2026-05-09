<?php

namespace App\Http\Controllers;

use App\Models\EventRating;
use App\Http\Requests\StoreEventRatingRequest;
use App\Http\Requests\UpdateEventRatingRequest;
use App\Http\Resources\EventRatingResource;
use Illuminate\Http\JsonResponse;

class EventRatingController extends Controller
{
    // عرض قائمة التقييمات
    public function index()
    {
        $ratings = EventRating::with(['user', 'event'])->get();
        return EventRatingResource::collection($ratings);
    }

    // إضافة أو تحديث تقييم فعالية
    public function store(StoreEventRatingRequest $request): JsonResponse
    {
        $rating = EventRating::updateOrCreate(
            [
                'user_id'  => auth()->id(),
                'event_id' => $request->event_id,
            ],
            [
                'rating_value' => $request->rating_value,
                'created_at'   => now(), // إضافة الوقت يدوياً
            ]
        );

        return response()->json([
            'message' => 'Rating saved successfully',
            'data'    => new EventRatingResource($rating)
        ], 201);
    }

    // حذف التقييم (يسمح فقط لصاحب التقييم)
    public function destroy(EventRating $eventRating): JsonResponse
    {
        if ($eventRating->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized action'], 403);
        }

        $eventRating->delete();
        return response()->json(['message' => 'Rating deleted successfully']);
    }
}