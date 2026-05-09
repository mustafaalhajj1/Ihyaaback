<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * عرض جميع إشعارات المستخدم الحالي.
     */
    public function index()
    {
        // جلب الإشعارات المرتبطة بالمستخدم اللي عامل Login
        $notifications = Notification::where('user_id', auth()->id())
                        ->orderBy('date', 'desc')
                        ->get();

        return NotificationResource::collection($notifications);
    }

    /**
     * عرض إشعار محدد.
     */
    public function show(Notification $notification)
    {
        // التأكد أن الإشعار يخص المستخدم الحالي قبل عرضه
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return new NotificationResource($notification);
    }

    /**
     * تحديث حالة الإشعار (مثلاً من unread إلى read).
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

    /**
     * حذف إشعار.
     */
    public function destroy(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $notification->delete();
        return response()->json(['message' => 'تم حذف الإشعار بنجاح']);
    }
}