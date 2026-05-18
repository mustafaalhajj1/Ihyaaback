<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // عرض جميع الكتب وإتاحة البحث والفلترة للجميع (مسجلين وزوار)
    public function index(Request $request)
    {
        // 1. بناء الاستعلام الأساسي مع تحميل العلاقات مسبقاً (Eager Loading) وتحسين الأداء
        $query = Book::with(['authors', 'categories', 'publishers'])
                     ->withCount('bookRatings');

        // 2. [تعديل] البحث النصي بالعنوان مع ميزة تسوية الحروف العربية
        $query->when($request->search, function ($q, $search) {
            
            // تهيئة النص المستلم واستبدال الحروف المتشابهة بنمط مرن يفهمه الـ SQL
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $search);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

            // استخدام REGEXP بدلاً من Like التقليدية لتطبيق الفلترة الذكية
            $q->where('title', 'REGEXP', $regexPattern);
        });

        // 3. الفلترة حسب الفئة (Category)
        $query->when($request->category_id, function ($q, $categoryId) {
            $q->whereHas('categories', function ($inner) use ($categoryId) {
                $inner->where('categories.id', $categoryId);
            });
        });

        // 4. الفلترة حسب الناشر (Publisher)
        $query->when($request->publisher_id, function ($q, $publisherId) {
            $q->whereHas('publishers', function ($inner) use ($publisherId) {
                $inner->where('publishers.id', $publisherId);
            });
        });

        // 5. الفلترة حسب الكاتب (Author)
        $query->when($request->author_id, function ($q, $authorId) {
            $q->whereHas('authors', function ($inner) use ($authorId) {
                $inner->where('authors.id', $authorId);
            });
        });

        // 6. الفلترة حسب اللغة (Language)
        $query->when($request->language, function ($q, $language) {
            $q->where('language', $language);
        });

        // 7. الترتيب والترقيم بناءً على الـ Primary Key (id) تنازلياً
        $books = $query->orderBy('id', 'desc')->paginate(15);

        // 8. إرجاع النتائج عبر الـ Resource بتنسيق JSON الموحد
        return response()->json([
            'status' => true,
            'data'   => BookResource::collection($books)->response()->getData(true)
        ], 200);
    }

    // إضافة كتاب جديد
    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());

        $book->authors()->attach($request->authors);
        $book->categories()->attach($request->categories);
        $book->publishers()->attach($request->publishers);

        return response()->json([
            'status'  => true,
            "message" => "Book created successfully",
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

    // تحديث بيانات كتاب
    public function update(UpdateBookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $user = Auth::user();

        $userPublisherId = (int) $user->publisher_id;
        $userRoleName = strtolower(trim($user->role->role_name ?? '')); 

        $ownerIds = $book->publishers()->pluck('publishers.id')->map(fn($id) => (int)$id)->toArray();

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

        $userRoleName = strtolower(trim($user->role->role_name ?? ''));
        $userPublisherId = (int) $user->publisher_id;
        $ownerIds = $book->publishers->pluck('id')->toArray();

        if ($userRoleName === 'publisher' && in_array($userPublisherId, $ownerIds)) {
            
            $book->authors()->detach();
            $book->categories()->detach();
            $book->publishers()->detach();
            
            $book->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Book deleted successfully'
            ], 200);
        }

        return response()->json([
            'status' => false, 
            "message" => "Unauthorized action"
        ], 403);
    }
}