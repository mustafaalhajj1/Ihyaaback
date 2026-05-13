<?php

namespace App\Http\Controllers;

use App\Models\BookComment;
use App\Http\Requests\StoreBookCommentRequest;
use App\Http\Requests\UpdateBookCommentRequest;
use App\Http\Resources\BookCommentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BookCommentController extends Controller
{
    // 1. عرض الكل: متاح للجميع (زوار ومسجلين)
    public function index()
    {
        $comments = BookComment::with(['user', 'book'])->get();
        return BookCommentResource::collection($comments);
    }

    // 2. إضافة تعليق: متاح لـ (المسجل، الناشر، الأدمن) لأنهم جميعاً "Authenticated Users"
    public function store(StoreBookCommentRequest $request): JsonResponse
    {
        $comment = BookComment::create([
            'user_id'    => auth()->id(),
            'book_id'    => $request->book_id,
            'content'    => $request->input('content'),
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'تم إضافة التعليق بنجاح',
            'data'    => new BookCommentResource($comment)
        ], 201);
    }

    // 3. التعديل: (المسجل، الناشر، الأدمن) يعدلون تعليقاتهم الشخصية فقط
    // لا يمكن لأي رتبة تعديل تعليق رتبة أخرى
    public function update(UpdateBookCommentRequest $request, BookComment $bookComment): JsonResponse
    {
        // التحقق من الملكية: هل المعرف في التعليق يطابق معرف الشخص الذي يحاول التعديل؟
        if ($bookComment->user_id != auth()->id()) {
            return response()->json([
                'message' => 'عذراً، يمكنك تعديل تعليقك الشخصي فقط. لا تملك صلاحية تعديل تعليقات الآخرين.'
            ], 403);
        }

        $bookComment->update($request->validated());

        return response()->json([
            'message' => 'تم تحديث تعليقك بنجاح',
            'data'    => new BookCommentResource($bookComment)
        ]);
    }

    // 4. الحذف:
    // - المسجل والناشر: يحذفون تعليقاتهم فقط.
    // - الأدمن: يحذف تعليقه + أي تعليق آخر (رقابة).
    public function destroy(BookComment $bookComment): JsonResponse
    {
        $user = auth()->user();
        $userRole = strtolower(trim($user->role->role_name ?? ''));

        // الشرط: إذا كنت صاحب التعليق OR كنت أدمن
        if ($bookComment->user_id == $user->id || $userRole === 'admin') {
            $bookComment->delete();
            return response()->json(['message' => 'تم حذف التعليق بنجاح']);
        }

        return response()->json([
            'message' => 'عذراً، لا تملك الصلاحية لحذف هذا التعليق.'
        ], 403);
    }
}