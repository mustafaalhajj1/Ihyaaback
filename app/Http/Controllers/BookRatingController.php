<?php

namespace App\Http\Controllers;

use App\Models\BookRating;
use App\Http\Requests\StoreBookRatingRequest;
use App\Http\Resources\BookRatingResource;
use Illuminate\Http\JsonResponse;

class BookRatingController extends Controller
{
    // 1. عرض التقييمات: متاح للجميع
    public function index()
    {
        $ratings = BookRating::with(['user', 'book'])->get();
        return BookRatingResource::collection($ratings);
    }

    // 2. إضافة أو تحديث التقييم (قاعدة الملكية المطلقة)
    // المستخدم يعدل تقييمه الخاص فقط بإعادة الإرسال لنفس الكتاب
    public function store(StoreBookRatingRequest $request): JsonResponse
    {
        $rating = BookRating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'book_id' => $request->book_id,
            ],
            [
                'rating_value' => $request->rating_value,
                'created_at'   => now(),
            ]
        );

        return response()->json([
            'message' => 'تم حفظ التقييم بنجاح',
            'data'    => new BookRatingResource($rating)
        ], 201);
    }

    // 3. الحذف: (صاحب التقييم فقط)
    // تم إلغاء صلاحية الأدمن هنا لضمان الشفافية والمصداقية
    public function destroy(BookRating $bookRating): JsonResponse
    {
        // التحقق: هل الشخص الذي يحاول الحذف هو نفسه صاحب التقييم؟
        if ($bookRating->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'عذراً، لا يمكن لأي شخص حذف التقييم إلا صاحبه، حتى الإدارة لا تملك هذه الصلاحية لضمان المصداقية.'
            ], 403);
        }

        $bookRating->delete();

        return response()->json([
            'message' => 'تم حذف تقييمك بنجاح'
        ]);
    }
}