<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\BookRating;
use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecommendationSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. جلب الكتب والتصنيفات والمؤلفين ودور النشر المتاحة
        $books = Book::all();
        $categories = Category::all();
        $authors = Author::all();
        $publishers = Publisher::all();

        if ($books->count() < 6 || $categories->count() < 3 || $authors->count() < 4) {
            $this->command->error('يرجى التأكد من نجاح تشغيل ملفات السيرز السابقة أولاً!');
            return;
        }

        // استخراج معرفات دور النشر المتاحة ديناميكياً مع وضع قيم احتياطية للأمان
        $pub1 = $publishers->get(0)?->id ?? 1; // دار النشر الأولى (مثلاً التجريبية)
        $pub2 = $publishers->get(1)?->id ?? 2; // دار النشر الثانية (إن وجدت)

        // 2. جلب المستخدمين الجاهزين من الـ UserSeeder عبر الإيميل لضمان مطابقة الأدوار والصلاحيات
        $userAhmed = User::where('email', 'user@ihyaa.com')->first();
        $userSami  = User::where('email', 'sami@ihyaa.com')->first();
        $userOmar  = User::where('email', 'omar@ihyaa.com')->first();

        if (!$userAhmed || !$userSami || !$userOmar) {
            $this->command->error('فشل جلب المستخدمين المفحوصين من جدول users! تأكدي من تشغيل UserSeeder أولاً.');
            return;
        }

        // 3. ربط العلاقات في الجداول الوسيطة
        // -----------------------------------------------------------------
        
        // --- [ توزيع الكتب على دُور النشر في جدول publisher_book ] ---
        // كتاب [0] وكتاب [1] ينتميان لدار النشر الأولى
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[0]->id, 'publisher_id' => $pub1, 'publish_date' => '1956-01-01', 'edition' => 'الطبعة الأولى'
        ]);
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[1]->id, 'publisher_id' => $pub1, 'publish_date' => '1959-01-01', 'edition' => 'الطبعة الثانية'
        ]);

        // كتاب [2] وكتاب [3] ينتميان لدار النشر الثانية
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[2]->id, 'publisher_id' => $pub2, 'publish_date' => '1970-05-12', 'edition' => 'طبعة دار المعارف'
        ]);
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[3]->id, 'publisher_id' => $pub2, 'publish_date' => '1986-08-20', 'edition' => 'الطبعة الأولى'
        ]);

        // كتاب [4] ينتمي لدار النشر الأولى، وكتاب [5] ينتمي لدار النشر الثانية
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[4]->id, 'publisher_id' => $pub1, 'publish_date' => '1989-02-15', 'edition' => 'مترجم - الطبعة الرابعة'
        ]);
        DB::table('publisher_book')->insertOrIgnore([
            'book_id' => $books[5]->id, 'publisher_id' => $pub2, 'publish_date' => '1948-11-30', 'edition' => 'طبعة دار الفكر'
        ]);


        // --- [ ربط التصنيفات والمؤلفين ] ---
        // كتاب [0]: بين القصرين -> تصنيف [0] ، مؤلف [0]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[0]->id, 'category_id' => $categories[0]->id, 
            'is_active' => true, 'arabic_name' => 'روايات وأدب', 'english_name' => 'Novels'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[0]->id, 'author_id' => $authors[0]->id, 'Contribution_Type' => 'Primary Author'
        ]);

        // كتاب [1]: أولاد حارتنا -> تصنيف [0] ، مؤلف [0]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[1]->id, 'category_id' => $categories[0]->id, 
            'is_active' => true, 'arabic_name' => 'روايات وأدب', 'english_name' => 'Novels'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[1]->id, 'author_id' => $authors[0]->id, 'Contribution_Type' => 'Primary Author'
        ]);

        // كتاب [2]: رحلتي من الشك -> تصنيف [1] ، مؤلف [1]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[2]->id, 'category_id' => $categories[1]->id, 
            'is_active' => true, 'arabic_name' => 'فكر وعلم نفس', 'english_name' => 'Psychology'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[2]->id, 'author_id' => $authors[1]->id, 'Contribution_Type' => 'Primary Author'
        ]);

        // كتاب [3]: حوار مع صديقي الملحد -> تصنيف [1] ، مؤلف [1]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[3]->id, 'category_id' => $categories[1]->id, 
            'is_active' => true, 'arabic_name' => 'فكر وعلم نفس', 'english_name' => 'Psychology'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[3]->id, 'author_id' => $authors[1]->id, 'Contribution_Type' => 'Primary Author'
        ]);

        // كتاب [4]: العادات السبع -> تصنيف [1] ، مؤلف [2]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[4]->id, 'category_id' => $categories[1]->id, 
            'is_active' => true, 'arabic_name' => 'فكر وعلم نفس', 'english_name' => 'Psychology'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[4]->id, 'author_id' => $authors[2]->id, 'Contribution_Type' => 'Translator & Author'
        ]);

        // كتاب [5]: شروط النهضة -> تصنيف [2] ، مؤلف [3]
        DB::table('book_category')->insertOrIgnore([
            'book_id' => $books[5]->id, 'category_id' => $categories[2]->id, 
            'is_active' => true, 'arabic_name' => 'تاريخ وحضارة', 'english_name' => 'History'
        ]);
        DB::table('book_author')->insertOrIgnore([
            'book_id' => $books[5]->id, 'author_id' => $authors[3]->id, 'Contribution_Type' => 'Primary Author'
        ]);


        // 4. ضخ التقييمات الواقعية المتقاطعة المبنية على الفحص
        // -----------------------------------------------------------------
        
        // الأكثر رواجاً: كتاب "بين القصرين" يحصل على تقييمات ممتازة من المستخدمين الثلاثة
        BookRating::create(['user_id' => $userAhmed->id, 'book_id' => $books[0]->id, 'rating_value' => 5]);
        BookRating::create(['user_id' => $userSami->id, 'book_id' => $books[0]->id, 'rating_value' => 5]);
        BookRating::create(['user_id' => $userOmar->id, 'book_id' => $books[0]->id, 'rating_value' => 4]);

        // خوارزمية التشابه (Collaborative): أحمد وسامي متطابقان على كتاب "رحلتي من الشك"
        BookRating::create(['user_id' => $userAhmed->id, 'book_id' => $books[2]->id, 'rating_value' => 5]);
        BookRating::create(['user_id' => $userSami->id, 'book_id' => $books[2]->id, 'rating_value' => 5]);

        // سامي قرأ "أولاد حارتنا" وقيمها بـ 5.. ستوصى لأحمد تلقائياً كونه شبيه ذوق سامي ولم يقرأها
        BookRating::create(['user_id' => $userSami->id, 'book_id' => $books[1]->id, 'rating_value' => 5]);

        // خوارزمية المحتوى (Content-Based): عمر قيم "العادات السبع" بـ 5.. يوصى له بكتب الفكر وعلم النفس
        BookRating::create(['user_id' => $userOmar->id, 'book_id' => $books[4]->id, 'rating_value' => 5]);
    }
}