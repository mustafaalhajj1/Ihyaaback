<?php

namespace App\Http\Controllers;

use App\Models\BookRating;
use App\Http\Requests\StoreBookRatingRequest;
use App\Http\Requests\UpdateBookRatingRequest;
use App\Http\Resources\BookRatingResource;
use Illuminate\Http\JsonResponse;

class BookRatingController extends Controller
{
    // عرض كل التقييمات
    public function index()
    {
        return BookRatingResource::collection(BookRating::with(['user', 'book'])->get());
    }

    // إضافة تقييم أو تحديثه إذا كان موجوداً (Update or Create)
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
            'message' => 'تم تسجيل تقييمك بنجاح',
            'data'    => new BookRatingResource($rating)
        ], 201);
    }

    // حذف التقييم
    public function destroy(BookRating $bookRating): JsonResponse
    {
        if ($bookRating->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $bookRating->delete();
        return response()->json(['message' => 'تم حذف التقييم بنجاح']);
    }
}