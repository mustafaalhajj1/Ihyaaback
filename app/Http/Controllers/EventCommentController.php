<?php

namespace App\Http\Controllers;

use App\Models\EventComment;
use App\Http\Requests\StoreEventCommentRequest;
use App\Http\Requests\UpdateEventCommentRequest;
use App\Http\Resources\EventCommentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class EventCommentController extends Controller
{
    // 1. عرض كل تعليقات الفعاليات (متاح للجميع: زوار ومسجلين)
    public function index()
    {
        $comments = EventComment::with(['user', 'event'])->get();
        return EventCommentResource::collection($comments);
    }

    // 2. إضافة تعليق على فعالية (للمسجلين، الناشرين، والأدمن)
    public function store(StoreEventCommentRequest $request): JsonResponse
    {
        $comment = EventComment::create([
            'user_id'    => auth()->id(), // الربط التلقائي بصاحب التوكن
            'event_id'   => $request->event_id,
            'content'    => $request->input('content'),
            'created_at' => now(), // إضافة الوقت يدوياً لأن timestamps معطلة في الموديل
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'data'    => new EventCommentResource($comment)
        ], 201);
    }

    // 3. تحديث التعليق (صاحب التعليق فقط - حتى الأدمن لا يعدل كلام غيره)
    public function update(UpdateEventCommentRequest $request, EventComment $eventComment): JsonResponse
    {
        // التحقق من الملكية باستخدام == لتفادي مشاكل نوع البيانات
        if ($eventComment->user_id != auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized: You can only edit your own comments on events'
            ], 403);
        }

        $eventComment->update($request->validated());

        return response()->json([
            'message' => 'Event comment updated successfully',
            'data'    => new EventCommentResource($eventComment)
        ]);
    }

    // 4. حذف التعليق (صاحب التعليق "تراجع" أو الأدمن "رقابة محتوى")
    public function destroy(EventComment $eventComment): JsonResponse
    {
        $user = auth()->user();
        $userRole = strtolower(trim($user->role->role_name ?? ''));

        // الشرط: إذا كنت صاحب التعليق OR كنت أدمن
        if ($eventComment->user_id == $user->id || $userRole === 'admin') {
            $eventComment->delete();
            return response()->json(['message' => 'Event comment deleted successfully']);
        }

        return response()->json([
            'message' => 'Unauthorized: Only the owner or an admin can delete this comment'
        ], 403);
    }
}