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
    /**
     * 1. عرض الكل: متاح للجميع (الزوار العاديين والمسجلين)
     * يمكن لأي شخص يتصفح المعرض رؤية التعليقات والردود الشجرية.
     */
    public function index()
    {
        // جلب التعليقات الأساسية فقط (التي ليس لها parent_id) مع ردودها وأصحابها
        $comments = BookComment::with(['user', 'book', 'replies.user'])
                                ->whereNull('parent_id')
                                ->orderBy('id', 'desc')
                                ->get();

        return BookCommentResource::collection($comments);
    }

    /**
     * 2. إضافة تعليق أو "الرد على تعليق": [🔒 محمي للمسجلين فقط]
     * لا يمكن لزائر غير مسجل الدخول إرسال تعليق أو رد.
     */
    public function store(StoreBookCommentRequest $request): JsonResponse
    {
        // حماية إضافية: التحقق من أن المستخدم مسجل دخول بالفعل ولدينا معرف له
        if (!auth()->check()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، يجب عليك تسجيل الدخول أولاً لتتمكن من إضافة تعليقات أو الردود.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        // إنشاء التعليق أو الرد بناءً على المدخلات
        $comment = BookComment::create([
            'user_id'    => auth()->id(), // المعرف التلقائي من التوكن الحية للمسجل
            'book_id'    => $request->book_id,
            'content'    => $request->input('content'),
            'parent_id'  => $request->input('parent_id'), // يحتوي على معرف التعليق الأصلي إذا كان رداً، أو null إذا كان تعليقاً عادياً
            'created_at' => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => $request->has('parent_id') ? 'تم إضافة الرد بنجاح.' : 'تم إضافة التعليق بنجاح.',
            'data'    => new BookCommentResource($comment->load('user'))
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 3. التعديل: (المسجلين والناشرين والأدمن) يعدلون تعليقاتهم الشخصية فقط
     */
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
            'message' => 'تم تحديث تعليقك بنجاح.',
            'data'    => new BookCommentResource($bookComment)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 4. الحذف:
     * - المستخدم العادي والناشر: يحذفون تعليقاتهم الشخصية فقط.
     * - الأدمن: يحذف تعليقه الشخصي + أي تعليق آخر (صلاحية الرقابة).
     */
    public function destroy(BookComment $bookComment): JsonResponse
    {
        $user = auth()->user();
        $userRole = strtolower(trim($user->role->role_name ?? ''));

        // الشرط: إذا كنت صاحب التعليق/الرد أو كنت أدمن المعرض
        if ($bookComment->user_id == $user->id || $userRole === 'admin') {
            
            // سيقوم بحذف التعليق والردود التابعة له تلقائياً بفضل الـ Cascade
            $bookComment->delete();
            
            return response()->json([
                'status'  => true,
                'message' => 'تم حذف التعليق بنجاح.'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'status'  => false,
            'message' => 'عذراً، لا تملك الصلاحية لحذف هذا التعليق.'
        ], 403, [], JSON_UNESCAPED_UNICODE);
    }
}