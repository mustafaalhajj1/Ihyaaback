<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRating; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\RecommendationBookResource; // 🔥 استيراد الريسورس الجديد هنا

class RecommendationController extends Controller
{
    /**
     * الدالة الرئيسية لجلب أقسام التوصية الثلاثة مصفاة عبر الـ Resource
     */
    public function getRecommendations()
    {
        // التعرف على المستخدم عبر سانكتوم إن وجد، دون إجبار الزائر على تسجيل الدخول
        $user = Auth::guard('sanctum')->user();
        
        // 1. القسم الثالث: الأكثر رواجاً (يعمل دائماً لجميع الزوار)
        $popularBooks = $this->getPopularBooks();

        // إذا كان المستخدم ضيفاً أو مسجلاً ولكن ليس لديه أي تقييم سابق
        if (!$user || !BookRating::where('user_id', $user->id)->exists()) {
            return response()->json([
                'personalized'     => false,
                'popular_books'    => RecommendationBookResource::collection($popularBooks), // 🔥 تغليف بالريسورس
                'based_on_history' => [],
                'similar_users'    => []
            ]);
        }

        // 2. القسم الأول: موصى به لك (بناءً على تفضيلات المحتوى والمؤلفين)
        $basedOnHistory = $this->getContentBasedRecommendations($user->id);

        // 3. القسم الثاني: قراء يشبهونك أعجبهم أيضاً (تعاوني)
        $similarUsersBooks = $this->getCollaborativeRecommendations($user->id);

        return response()->json([
            'personalized'     => true,
            'popular_books'    => RecommendationBookResource::collection($popularBooks),       // 🔥 تغليف بالريسورس
            'based_on_history' => RecommendationBookResource::collection($basedOnHistory),    // 🔥 تغليف بالريسورس
            'similar_users'    => RecommendationBookResource::collection($similarUsersBooks)  // 🔥 تغليف بالريسورس
        ]);
    }

    /**
     * القسم الأول: موصى به لك (يتوافق مع علاقات Many-to-Many وجداولك الوسيطة)
     */
    private function getContentBasedRecommendations($userId)
    {
        $myFavoriteBookIds = BookRating::where('user_id', $userId)
            ->where('rating_value', '>=', 4)
            ->orderByDesc('created_at')
            ->limit(3)
            ->pluck('book_id');

        if ($myFavoriteBookIds->isEmpty()) {
            return collect([]); // إرجاع مجموعة فارغة متوافقة مع الريسورس
        }

        $categoryIds = \DB::table('book_category')->whereIn('book_id', $myFavoriteBookIds)->pluck('category_id')->unique();
        $authorIds = \DB::table('book_author')->whereIn('book_id', $myFavoriteBookIds)->pluck('author_id')->unique();

        // 💡 تم إضافة 'publishers' إلى الـ eager loading ليتوافق مع حقول الريسورس
        return Book::with(['authors', 'categories', 'publishers']) 
            ->whereNotIn('id', function($query) use ($userId) {
                $query->select('book_id')->from('book_ratings')->where('user_id', $userId);
            })
            ->where(function($query) use ($categoryIds, $authorIds) {
                $query->whereHas('categories', function($q) use ($categoryIds) {
                    $q->whereIn('categories.id', $categoryIds);
                })
                ->orWhereHas('authors', function($q) use ($authorIds) {
                    $q->whereIn('authors.id', $authorIds);
                });
            })
            ->withAvg('bookRatings', 'rating_value')
            ->orderByDesc('book_ratings_avg_rating_value')
            ->limit(10)
            ->get();
    }

    /**
     * القسم الثاني: قراء يشبهونك أعجبهم أيضاً (تعاوني بالـ SQL النقي)
     */
    private function getCollaborativeRecommendations($userId)
    {
        $myRatedBooks = BookRating::where('user_id', $userId)->where('rating_value', '>=', 4)->pluck('book_id');

        $similarUserIds = BookRating::whereIn('book_id', $myRatedBooks)
            ->where('user_id', '!=', $userId)
            ->where('rating_value', '>=', 4)
            ->groupBy('user_id')
            ->orderByRaw('COUNT(book_id) DESC') 
            ->limit(5)
            ->pluck('user_id');

        if ($similarUserIds->isEmpty()) {
            return collect([]); // إرجاع مجموعة فارغة متوافقة مع الريسورس
        }

        // 💡 تم إضافة 'publishers' إلى الـ eager loading
        return Book::with(['authors', 'categories', 'publishers'])
            ->whereNotIn('id', function($query) use ($userId) {
                $query->select('book_id')->from('book_ratings')->where('user_id', $userId);
            })
            ->whereIn('id', function($query) use ($similarUserIds) {
                $query->select('book_id')
                      ->from('book_ratings')
                      ->whereIn('user_id', $similarUserIds)
                      ->where('rating_value', '>=', 4);
            })
            ->withAvg('bookRatings', 'rating_value')
            ->orderByDesc('book_ratings_avg_rating_value')
            ->limit(10)
            ->get();
    }

    /**
     * القسم الثالث: الأكثر رواجاً (إحصائي عام)
     */
    private function getPopularBooks()
    {
        // 💡 تم إضافة 'publishers' إلى الـ eager loading لضمان السرعة
        return Book::with(['authors', 'categories', 'publishers'])
            ->withAvg('bookRatings', 'rating_value') 
            ->withCount('bookRatings')               
            ->having('book_ratings_count', '>=', 3)  
            ->orderByDesc('book_ratings_avg_rating_value')
            ->limit(10)
            ->get();
    }
}