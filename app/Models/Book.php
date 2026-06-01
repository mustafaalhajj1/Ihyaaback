<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\BookRating;  // استدعاء موديل التقييمات
use App\Models\BookComment; // استدعاء موديل التعليقات
use App\Models\User;        // استدعاء موديل المستخدمين للمفضلة

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';
   
    // ⚠️ [تنبيه هام للمناقشة]: بما أننا لم نضف حقول created_at و updated_at في الميجريشن الأخير، نتركها false
    // ولكن إذا أضفت سطر $table->timestamps() في الميجريشن، قم بتغيير هذه القيمة إلى true.
    public $timestamps = false; 

    protected $fillable = [
        'title',
        'description',
        'publication_year',
        'language',
        'cover_image' // 🔥 التعديل الأول: السماح بحفظ مسار صورة غلاف الكتاب في قاعدة البيانات (Mass Assignment)
    ];

    /**
     * علاقة الكتاب بالمؤلفين (متعدد إلى متعدد)
     */
    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_author', 'book_id', 'author_id');
    }

    /**
     * علاقة الكتاب بالفئات/التصنيفات (متعدد إلى متعدد)
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category', 'book_id', 'category_id');
    }

    /**
     * علاقة الكتاب بدُور النشر (متعدد إلى متعدد)
     */
    public function publishers()
    {
        return $this->belongsToMany(Publisher::class, 'publisher_book', 'book_id', 'publisher_id');
    }

    /**
     * علاقة الكتاب بالتقييمات (واحد إلى متعدد)
     * مضافة بناءً على جدول Book_Rating في المخطط
     */
    public function bookRatings()
    {
        return $this->hasMany(BookRating::class, 'book_id'); 
    }

    /**
     * علاقة الكتاب بالتعليقات (واحد إلى متعدد)
     * مضافة بناءً على جدول Book_Comment في المخطط
     */
    public function bookComments()
    {
        return $this->hasMany(BookComment::class, 'book_id');
    }

    /**
     * علاقة المفضلة (متعدد إلى متعدد)
     */
    public function favorite()
    {
        // 🔥 التعديل الثاني والذكي: قمنا بتصحيح أسماء الحقول الوسيطة لتطابق جداول الربط لتعمل دالة الـ count() بالملّي
        return $this->belongsToMany(User::class, 'favorites', 'book_id', 'user_id');
    }
}