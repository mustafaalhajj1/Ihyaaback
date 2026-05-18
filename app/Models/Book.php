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
   
    // إذا كان جدول books يحتوي على حقول created_at و updated_at اجعلها true
    public $timestamps = false; 

    protected $fillable = [
        'title',
        'description',
        'publication_year',
        'language'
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
        // ملاحظة: إذا كان اسم حقل الـ Foreign Key في جدول التقييمات هو book_id استبدل 'BookBook_id' بـ 'book_id'
    }

    /**
     * علاقة الكتاب بالتعليقات (واحد إلى متعدد)
     * مضافة بناءً على جدول Book_Comment في المخطط
     */
    public function bookComments()
    {
        return $this->hasMany(BookComment::class, 'book_id');

    }


    public function favorite()
    {
        return $this->belongsToMany(User::class, 'favorite', 'BookBook_id', 'Useruser_id');
    }
}