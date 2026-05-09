<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    // عرض جميع الكتب مع علاقاتها
    public function index()
    {
        $books = Book::with(['authors', 'categories', 'publishers'])->get();
        return response()->json([
            'status' => true,
            'data'   => BookResource::collection($books)
        ], 200);
    }

    // إضافة كتاب جديد
    public function store(StoreBookRequest $request)
    {
        // تخزين البيانات الأساسية
        $book = Book::create($request->validated());

        // ربط العلاقات في الجداول الوسيطة
        $book->authors()->attach($request->authors);
        $book->categories()->attach($request->categories);
        $book->publishers()->attach($request->publishers);

        return response()->json([
            'status'  => true,
            'message' => 'Book created successfully',
            'data'    => new BookResource($book->load(['authors', 'categories', 'publishers']))
        ], 201);
    }

    // عرض كتاب واحد
    public function show($id)
    {
        $book = Book::with(['authors', 'categories', 'publishers'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => new BookResource($book)
        ], 200);
    }

    // تحديث كتاب
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $user = Auth::user();

        // فحص صلاحية الناشر المرتبط بالكتاب
        if ($user->role === 'publisher' && $book->publishers->contains($user->publisher_id)) {
            
            $book->update($request->validated());

            // استخدام sync لتحديث العلاقات (حذف القديم ووضع الجديد)
            if ($request->has('authors'))    $book->authors()->sync($request->authors);
            if ($request->has('categories')) $book->categories()->sync($request->categories);
            if ($request->has('publishers')) $book->publishers()->sync($request->publishers);

            return response()->json([
                'status'  => true,
                'message' => 'Book updated successfully',
                'data'    => new BookResource($book->load(['authors', 'categories', 'publishers']))
            ], 200);
        }

        return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
    }

    // حذف كتاب
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'publisher' && $book->publishers->contains($user->publisher_id)) {
            // حذف الارتباطات أولاً
            $book->authors()->detach();
            $book->categories()->detach();
            $book->publishers()->detach();
            $book->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Book deleted successfully'
            ], 200);
        }

        return response()->json(['status' => false, 'message' => 'Unauthorized action'], 403);
    }
}