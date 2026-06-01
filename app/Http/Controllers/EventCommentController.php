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
    /**
     * 1. عرض كل تعليقات الفعاليات (متاح للجميع: زوار ومسجلين)
     * جلب التعليقات الرأسية فقط وتحميل ردودها التكرارية مع مستخدميها مسبقاً لمنع طلبات N+1.
     */
    public function index()
    {
        // 🔥 التعديل: تصفية البيانات لجلب التعليقات الأساسية فقط وحشو الردود بداخلها ديناميكياً
        $comments = EventComment::with(['user', 'event', 'replies.user'])
            ->whereNull('parent_id')
            ->orderBy('id', 'desc')
            ->get();

        return EventCommentResource::collection($comments);
    }

    /**
     * 2. إضافة تعليق أو "الرد على تعليق فعالية" (للمسجلين، الناشرين، والأدمن)
     */
    public function store(StoreEventCommentRequest $request): JsonResponse
    {
        // 🔥 التعديل: التقاط حقل الـ parent_id وحفظه ليرتبط الرد بالتعليق الأب فوراً
        $comment = EventComment::create([
            'user_id'    => auth()->id(), // الربط التلقائي بصاحب التوكن
            'event_id'   => $request->event_id,
            'content'    => $request->input('content'),
            'parent_id'  => $request->input('parent_id'), // يستقبل المعرف أو null تلقائياً
            'created_at' => now(), // إضافة الوقت يدوياً لأن timestamps معطلة في الموديل
        ]);

        return response()->json([
            'status'  => true,
            'message' => $request->has('parent_id') ? 'تم إضافة الرد على الفعالية بنجاح.' : 'تم إضافة التعليق على الفعالية بنجاح.',
            'data'    => new EventCommentResource($comment->load('user'))
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 3. تحديث التعليق (صاحب التعليق فقط - حتى الأدمن لا يعدل كلام غيره)
     */
    public function update(UpdateEventCommentRequest $request, EventComment $eventComment): JsonResponse
    {
        // التحقق من الملكية باستخدام == لتفادي مشاكل نوع البيانات
        if ($eventComment->user_id != auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، يمكنك تعديل مدخلاتك الشخصية فقط.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        $eventComment->update($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديث التعليق بنجاح.',
            'data'    => new EventCommentResource($eventComment)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 4. حذف التعليق (صاحب التعليق "تراجع" أو الأدمن "رقابة محتوى")
     */
    public function destroy(EventComment $eventComment): JsonResponse
    {
        $user = auth()->user();
        $userRole = strtolower(trim($user->role->role_name ?? ''));

        // الشرط: إذا كنت صاحب التعليق OR كنت أدمن
        if ($eventComment->user_id == $user->id || $userRole === 'admin') {
            
            // سيتم حذف التعليق مع كافة الردود المرتبطة به فوراً بفضل الـ Cascade On Delete في قاعدة البيانات
            $eventComment->delete();
            
            return response()->json([
                'status'  => true,
                'message' => 'تم حذف التعليق بنجاح.'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'status'  => false,
            'message' => 'عذراً، لا تملك الصلاحية الكافية لحذف هذا التعليق.'
        ], 403, [], JSON_UNESCAPED_UNICODE);
    }
}