<?php

namespace App\Http\Controllers;

use App\Models\BookComment;
use App\Http\Requests\StoreBookCommentRequest;
use App\Http\Requests\UpdateBookCommentRequest;
use App\Http\Resources\BookCommentResource;
use Illuminate\Http\JsonResponse;

class BookCommentController extends Controller
{
    // جلب كل التعليقات (يمكن تخصيصها لجلب تعليقات كتاب محدد)
    public function index()
    {
        $comments = BookComment::with(['user', 'book'])->get();
        return BookCommentResource::collection($comments);
    }

    // إضافة تعليق جديد
    public function store(StoreBookCommentRequest $request): JsonResponse
    {
        $comment = BookComment::create([
            'user_id'    => auth()->id(), // ربط بالتوكن الحالي
            'book_id'    => $request->book_id,
            'content'    => $request->input('content'),
            'created_at' => now(), // لأن الـ timestamps معطلة في الموديل
        ]);

        return response()->json([
            'message' => 'Comment added successfully',
            'data'    => new BookCommentResource($comment)
        ], 201);
    }

    // تحديث التعليق (صاحب التعليق فقط)
    public function update(UpdateBookCommentRequest $request, BookComment $bookComment): JsonResponse
    {
        if ($bookComment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $bookComment->update($request->validated());

        return response()->json([
            'message' => 'Comment updated successfully',
            'data'    => new BookCommentResource($bookComment)
        ]);
    }

    // حذف التعليق
    public function destroy(BookComment $bookComment): JsonResponse
    {
        if ($bookComment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $bookComment->delete();
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}