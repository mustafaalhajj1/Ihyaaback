<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\BookRating;  
use App\Models\Notification;
use Carbon\Carbon;           // استدعاء كلاس الوقت كربون
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // استدعاء كلاس حزم التخزين لحذف الصور القديمة

class BookController extends Controller
{
    // عرض جميع الكتب وإتاحة البحث والفلترة والترتيب التفاعلي للجميع (مسجلين وزوار)
    public function index(Request $request)
    {
        // 1. بناء الاستعلام الأساسي مع تحميل العلاقات مسبقاً (Eager Loading) وتحسين الأداء
        $query = Book::with(['authors', 'categories', 'publishers'])
                     ->withCount(['bookRatings', 'favorite'])
                     ->withAvg('bookRatings', 'rating_value');

        // 2. البحث النصي بالعنوان مع ميزة تسوية الحروف العربية
        $query->when($request->search, function ($q, $search) {
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $search);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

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

        // ======= [ نظام التصنيف والترتيب التفاعلي للكتب ] =======
        if ($request->sort_by === 'top_rated') {
            $query->orderByDesc('book_ratings_avg_rating_value');
        } elseif ($request->sort_by === 'most_favorited') {
            $query->orderByDesc('favorite_count');
        } else {
            $query->orderBy('id', 'desc');
        }

        // 8. تطبيق الترقيم (Pagination) لـ 15 كتاب في الصفحة
        $books = $query->paginate(15);

        // 9. إرجاع النتائج عبر الـ Resource بتنسيق JSON الموحد مع منع تشفير الكلمات العربية
        return response()->json([
            'status' => true,
            'data'   => BookResource::collection($books)->response()->getData(true)
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    // إضافة كتاب جديد وإشعار المهتمين تلقائياً (بناءً على التقييمات والمفضلة)
    public function store(StoreBookRequest $request)
    {
        // أخذ البيانات التي تم التحقق من صحتها في الـ Request
        $validatedData = $request->validated();

        // 🔥 [التعديل المنتظر]: استقبال ملف صورة الغلاف ورفعه وتخزينه في مجلد public/books_covers
        if ($request->hasFile('cover_image')) {
            $validatedData['cover_image'] = $request->file('cover_image')->store('books_covers', 'public');
        }

        // 1. إنشاء الكتاب وحفظه بالبيانات شاملة مسار الصورة الجديد
        $book = Book::create($validatedData);

        // 2. ربط العلاقات بالجداول الوسيطة كما هي عندك
        $book->authors()->attach($request->authors);
        $book->categories()->attach($request->categories);
        $book->publishers()->attach($request->publishers);

        // ================= [ نظام الإشعارات والتوصية الفورية المطور ] =================
        $categoryIds = $request->categories ?? [];
        $authorIds = $request->authors ?? [];

        if (!empty($categoryIds) || !empty($authorIds)) {
            
            $usersFromRatings = BookRating::where('rating_value', '>=', 4)
                ->where(function ($query) use ($categoryIds, $authorIds) {
                    $query->whereIn('book_id', function ($q) use ($categoryIds) {
                        $q->select('book_id')->from('book_category')->whereIn('category_id', $categoryIds);
                    })
                    ->orWhereIn('book_id', function ($q) use ($authorIds) {
                        $q->select('book_id')->from('book_author')->whereIn('author_id', $authorIds);
                    });
                })
                ->pluck('user_id');

            $usersFromFavorites = DB::table('favorites')
                ->where(function ($query) use ($categoryIds, $authorIds) {
                    $query->whereIn('book_id', function ($q) use ($categoryIds) {
                        $q->select('book_id')->from('book_category')->whereIn('category_id', $categoryIds);
                    })
                    ->orWhereIn('book_id', function ($q) use ($authorIds) {
                        $q->select('book_id')->from('book_author')->whereIn('author_id', $authorIds);
                    });
                })
                ->pluck('user_id');

            $allInterestedUserIds = $usersFromRatings->merge($usersFromFavorites)->unique();

            $notificationsData = [];
            $currentTime = Carbon::now();

            foreach ($allInterestedUserIds as $userId) {
                $notificationsData[] = [
                    'user_id'    => $userId,
                    'message'    => 'بناءً على اهتماماتك ومفضلتك، تم إضافة كتاب جديد في المعرض قد يعجبك بعنوان: ' . $book->title,
                    'date'       => $currentTime,
                    'status'     => 'unread',
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ];
            }

            if (count($notificationsData) > 0) {
                Notification::insert($notificationsData);
            }
        }
        // =========================================================================

        return response()->json([
            'status'  => true,
            'message' => 'Book created successfully',
            'data'    => new BookResource($book->load(['authors', 'categories', 'publishers']))
        ], 201, [], JSON_UNESCAPED_UNICODE);
    }

    // عرض كتاب واحد
    public function show($id)
    {
        $book = Book::with(['authors', 'categories', 'publishers'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => new BookResource($book)
        ], 200, [], JSON_UNESCAPED_UNICODE);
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
            
            $validatedData = $request->validated();

            // 🔥 [التعديل المنتظر]: في حال قام المستخدم برفع صورة غلاف جديدة أثناء التعديل
            if ($request->hasFile('cover_image')) {
                // حذف الغلاف القديم من السيرفر لتوفير المساحة وعدم تراكم الصور المهملة
                if ($book->cover_image) {
                    Storage::disk('public')->delete($book->cover_image);
                }
                // تخزين الصورة الجديدة
                $validatedData['cover_image'] = $request->file('cover_image')->store('books_covers', 'public');
            }

            $book->update($validatedData);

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
            ], 200, [], JSON_UNESCAPED_UNICODE);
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
            
            // حذف ملف الصورة الفعلي من السيرفر عند حذف الكتاب بشكل نهائي لضمان نظافة السيرفر
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $book->authors()->detach();
            $book->categories()->detach();
            $book->publishers()->detach();
            
            $book->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Book deleted successfully'
            ], 200, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'status' => false, 
            "message" => "Unauthorized action"
        ], 403);
    }
}