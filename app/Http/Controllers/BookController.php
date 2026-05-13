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

 public function update(UpdateBookRequest $request, $id)
{
    $book = Book::findOrFail($id);
    $user = Auth::user();

    // جلب الـ ID والتأكد أنه رقم Integer
    $userPublisherId = (int) $user->publisher_id;
    
    // جلب الرول والتأكد أنها حروف صغيرة وبدون مسافات
    $userRoleName = strtolower(trim($user->role->role_name ?? '')); 

    // جلب مالكي الكتاب وتحويل كل الـ IDs لأرقام Integer
    $ownerIds = $book->publishers()->pluck('publishers.id')->map(fn($id) => (int)$id)->toArray();

    // المقارنة الآن ستنجح حتماً لأن الأنواع متطابقة
    if ($userRoleName === 'publisher' && in_array($userPublisherId, $ownerIds)) {
        
        $book->update($request->validated());

        if ($request->has('authors'))    $book->authors()->sync($request->authors);
        if ($request->has('categories')) $book->categories()->sync($request->categories);
        
        if ($request->has('publishers')) {
            $pids = $request->publishers;
            if (!in_array($userPublisherId, $pids)) $pids[] = $userPublisherId;
            $book->publishers()->sync($pids);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Book updated successfully',
            'data'    => new BookResource($book->load(['authors', 'categories', 'publishers']))
        ], 200);
    }

    return response()->json([
        'status' => false,
        'message' => 'Unauthorized: Data mismatch',
        'debug' => [
            'role_check' => ($userRoleName === 'publisher'),
            'id_check' => in_array($userPublisherId, $ownerIds)
        ]
    ], 403);
}

    // حذف كتاب
   public function destroy($id)
{
    $book = Book::findOrFail($id);
    $user = Auth::user();

    // 1. الوصول الصحيح لاسم الدور (حروف صغيرة لضمان المطابقة)
    $userRoleName = strtolower(trim($user->role->role_name ?? ''));

    // 2. الحصول على ID الناشر وتحويله لرقم
    $userPublisherId = (int) $user->publisher_id;

    // 3. التحقق من الملكية (استخدام pluck لضمان الحصول على مصفوفة أرقام صافية)
    $ownerIds = $book->publishers->pluck('id')->toArray();

    if ($userRoleName === 'publisher' && in_array($userPublisherId, $ownerIds)) {
        
        // حذف الارتباطات (Pivot tables)
        $book->authors()->detach();
        $book->categories()->detach();
        $book->publishers()->detach();
        
        // حذف الكتاب
        $book->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Book deleted successfully'
        ], 200);
    }

    return response()->json([
        'status' => false, 
        'message' => 'Unauthorized action'
    ], 403);
}
}