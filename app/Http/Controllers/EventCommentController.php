<?php

namespace App\Http\Controllers;

use App\Models\EventComment;
use App\Http\Requests\StoreEventCommentRequest;
use App\Http\Requests\UpdateEventCommentRequest;
use App\Http\Resources\EventCommentResource;
use Illuminate\Http\JsonResponse;

class EventCommentController extends Controller
{
    // عرض كل التعليقات (يمكن تخصيصها لجلب تعليقات فعالية محددة)
    public function index()
    {
        $comments = EventComment::with(['user', 'event'])->get();
        return EventCommentResource::collection($comments);
    }

    // إضافة تعليق جديد على فعالية
    public function store(StoreEventCommentRequest $request): JsonResponse
    {
        $comment = EventComment::create([
            'user_id'    => auth()->id(),
            'event_id'   => $request->event_id,
            'content'    => $request->input('content'),
            'created_at' => now(), // إضافة الوقت يدوياً لأن timestamps معطلة
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'data'    => new EventCommentResource($comment)
        ], 201);
    }

    // تحديث التعليق (يسمح فقط لصاحب التعليق)
    public function update(UpdateEventCommentRequest $request, EventComment $eventComment): JsonResponse
    {
        if ($eventComment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized action'], 403);
        }

        $eventComment->update($request->validated());

        return response()->json([
            'message' => 'Comment updated successfully',
            'data'    => new EventCommentResource($eventComment)
        ]);
    }

    // حذف التعليق
    public function destroy(EventComment $eventComment): JsonResponse
    {
        if ($eventComment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized action'], 403);
        }

        $eventComment->delete();
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}