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
        // 🔥 التعديل الأول: نجلب التعليقات الأساسية فقط (التي ليس لها parent_id)
        // ونقوم بتحميل ردودها والـ user الخاص بكل رد مسبقاً (Eager Loading) لبنائها كشجرة بـ React
        $comments = BookComment::with(['user', 'book', 'replies.user'])
                                ->whereNull('parent_id')
                                ->orderBy('id', 'desc')
                                ->get();

        return BookCommentResource::collection($comments);
    }

    // 2. إضافة تعليق أو "الرد على تعليق": متاح لـ (المسجل، الناشر، الأدمن)
    public function store(StoreBookCommentRequest $request): JsonResponse
    {
        // 🔥 التعديل الثاني: استقبال الـ parent_id ديناميكياً من الفرونت إند
        $comment = BookComment::create([
            'user_id'    => auth()->id(),
            'book_id'    => $request->book_id,
            'content'    => $request->input('content'),
            'parent_id'  => $request->input('parent_id'), // سيحفظ معرف التعليق الأصلي إذا كان رد، أو null إذا كان تعليقاً عادياً
            'created_at' => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => $request->has('parent_id') ? 'تم إضافة الرد بنجاح' : 'تم إضافة التعليق بنجاح',
            'data'    => new BookCommentResource($comment->load('user'))
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    // 3. التعديل: (المسجل، الناشر، الأدمن) يعدلون تعليقاتهم أو ردودهم الشخصية فقط
    public function update(UpdateBookCommentRequest $request, BookComment $bookComment): JsonResponse
    {
        // التحقق من الملكية الشخصية للتعليق/الرد
        if ($bookComment->user_id != auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، يمكنك تعديل مدخلاتك الشخصية فقط.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        $bookComment->update($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديث تعليقك بنجاح',
            'data'    => new BookCommentResource($bookComment)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 4. الحذف:
    // - المسجل والناشر: يحذفون تعليقاتهم وردودهم الشخصية فقط.
    // - الأدمن: يحذف تعليقه + أي تعليق أو رد آخر (رقابة).
    public function destroy(BookComment $bookComment): JsonResponse
    {
        $user = auth()->user();
        $userRole = strtolower(trim($user->role->role_name ?? ''));

        // الشرط: إذا كنت صاحب التعليق/الرد OR كنت أدمن المعرض
        if ($bookComment->user_id == $user->id || $userRole === 'admin') {
            
            // سيقوم تلقائياً بحذف الردود التابعة له من الداتا بيس بفضل الـ cascadeOnDelete بالميجريشن
            $bookComment->delete();
            
            return response()->json([
                'status'  => true,
                'message' => 'تم حذف التعليق بنجاح'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'status'  => false,
            'message' => 'عذراً، لا تملك الصلاحية لحذف هذا التعليق.'
        ], 403, [], JSON_UNESCAPED_UNICODE);
    }
}