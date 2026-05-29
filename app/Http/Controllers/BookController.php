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

   // إضافة كتاب جديد وإشعار المهتمين تلقائياً (بناءً على التقييمات والمفضلة)
public function store(StoreBookRequest $request)
{
    // 1. إنشاء الكتاب وحفظه
    $book = Book::create($request->validated());

    // 2. ربط العلاقات بالجداول الوسيطة كما هي عندك
    $book->authors()->attach($request->authors);
    $book->categories()->attach($request->categories);
    $book->publishers()->attach($request->publishers);

    // ================= [ نظام الإشعارات والتوصية الفورية المطور ] =================
    
    $categoryIds = $request->categories ?? [];
    $authorIds = $request->authors ?? [];

    if (!empty($categoryIds) || !empty($authorIds)) {
        
        // أ) جلب المستخدمين المهتمين بناءً على تقييماتهم السابقة العالية (>= 4)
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

        // ب) [جديد] جلب المستخدمين المهتمين لأنهم أضافوا كتباً مشابهة إلى مفضلتهم سابقاً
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

        // جـ) دمج القائمتين معاً وحذف التكرار لضمان إرسال إشعار واحد فقط لكل مستخدم
        $allInterestedUserIds = $usersFromRatings->merge($usersFromFavorites)->unique();

        // د) تجهيز مصفوفة الإشعارات للإدخال الجماعي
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

        // هـ) الإدخال في قاعدة البيانات إذا كانت القائمة تحتوي على مستخدمين
        if (count($notificationsData) > 0) {
            Notification::insert($notificationsData);
        }
    }
    // =========================================================================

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