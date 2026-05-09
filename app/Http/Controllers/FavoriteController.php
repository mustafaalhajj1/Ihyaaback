<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Http\Resources\FavoriteResource;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // عرض مفضلات المستخدم الحالي
    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())->with('book')->get();
        return FavoriteResource::collection($favorites);
    }

    // إضافة أو حذف كتاب من المفضلة (Toggle)
    public function store(Request $request)
    {
        // تحقق سريع بدون ملف Request
        $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $userId = auth()->id();
        $bookId = $request->book_id;

        // ابحث إذا كان الكتاب موجوداً مسبقاً في مفضلة هذا المستخدم
        $favorite = Favorite::where('user_id', $userId)->where('book_id', $bookId)->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['message' => 'تمت إزالة الكتاب من المفضلة']);
        }

        Favorite::create([
            'user_id' => $userId,
            'book_id' => $bookId
        ]);

        return response()->json(['message' => 'تمت إضافة الكتاب إلى المفضلة'], 201);
    }

    // حذف مباشر (اختياري إذا لم ترد استخدام ميثود store للتبديل)
    public function destroy(Favorite $favorite)
    {
        if ($favorite->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $favorite->delete();
        return response()->json(['message' => 'تم الحذف من المفضلة']);
    }
}