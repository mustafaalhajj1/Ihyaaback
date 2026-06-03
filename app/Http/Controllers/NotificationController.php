<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    
    /* عرض جميع إشعارات المستخدم الحالي.
     */
    public function index()
    {
        // جلب الإشعارات المرتبطة بالمستخدم اللي عامل Login
        $notifications = Notification::where('user_id', auth()->id())
                        ->orderBy('date', 'desc')
                        ->get();

        return NotificationResource::collection($notifications);
    }

    
    /* عرض إشعار محدد.
     */
    public function show(Notification $notification)
    {
        // التأكد أن الإشعار يخص المستخدم الحالي قبل عرضه
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return new NotificationResource($notification);
    }

    
    /* تحديث حالة إشعار معين (مثلاً من unread إلى read).
     */
    public function update(Request $request, Notification $notification): JsonResponse
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // تحديث بسيط للحالة بدون ملف Request مستقل
        $notification->update([
            'status' => $request->status ?? 'read'
        ]);

        return response()->json([
            'message' => 'تم تحديث حالة الإشعار',
            'data'    => new NotificationResource($notification)
        ]);
    }

    
    /* تعيين جميع إشعارات المستخدم الحالي كمقروءة دفعة واحدة.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        Notification::where('user_id', auth()->id())
            ->where('status', 'unread') // يبحث فقط عن غير المقروءة لتوفير الأداء
            ->update(['status' => 'read']);

        return response()->json([
            'message' => 'تم تعيين جميع الإشعارات كمقروءة بنجاح'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}