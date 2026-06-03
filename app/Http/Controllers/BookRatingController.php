<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRating;
use App\Http\Requests\StoreBookRatingRequest;
use App\Http\Resources\BookRatingResource;
use Illuminate\Http\JsonResponse;

class BookRatingController extends Controller
{
    /**
     * 1. عرض التقييمات والمتوسطات: [🔓 متاح للجميع - زوار ومسجلين]
     * متاح علناً للكل لرؤية متوسط التقييمات لكل كتاب وإجمالي عدد المصوتين بـ Query سريع ومحسن.
     */
    public function index()
    {
        $booksWithRatings = Book::withAvg('bookRatings', 'rating_value')
            ->withCount('bookRatings')
            ->has('bookRatings')
            ->get()
            ->map(function ($book) {
                return [
                    'book_id'        => $book->id,
                    'book_title'     => $book->title,
                    'average_rating' => round($book->book_ratings_avg_rating_value, 1) ?? 0,
                    'total_ratings'  => $book->book_ratings_count,
                ];
            });

        return response()->json([
            'status' => true,
            'data'   => $booksWithRatings
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 2. إضافة أو تحديث التقييم: [🔒 محمي للمسجلين فقط]
     * فحص صارم لمنع الزوار، والسماح فقط لمن يملك حساباً وتوكن نشط بالتقييم.
     */
    public function store(StoreBookRatingRequest $request): JsonResponse
    {
        // 🛡️ حماية برمجية إضافية: منع غير المسجلين فوراً
        if (!auth()->check()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، يجب عليك تسجيل الدخول أولاً لتتمكن من تقييم الكتب.'
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        // قاعدة الملكية المطلقة: تحديث التقييم الحالي أو إنشاء جديد لنفس الكتاب لمنع التكرار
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
            'status'  => true,
            'message' => 'تم حفظ تقييمك بنجاح.',
            'data'    => new BookRatingResource($rating)
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 3. الحذف: [🔒 صاحب التقييم الشخصي فقط]
     */
    public function destroy(BookRating $bookRating): JsonResponse
    {
        // التحقق الصارم من أن المستخدم يحذف تقييمه الشخصي فقط
        if ($bookRating->user_id !== auth()->id()) {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لا يمكن لأي شخص حذف التقييم إلا صاحبه، حتى الإدارة لا تملك هذه الصلاحية لضمان المصداقية والشفافية.'
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        $bookRating->delete();

        return response()->json([
            'status'  => true,
            'message' => 'تم حذف تقييمك بنجاح.'
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}