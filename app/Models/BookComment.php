<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Book;

class BookComment extends Model
{
    use HasFactory;

    protected $table = 'book_comments';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'book_id',
        'content',
        'parent_id', // 🔥 التعديل الأول: السماح بحفظ معرف التعليق الأب (الردود)
        'created_at'
    ];

    // ================== العلاقات ==================

    /**
     * علاقة التعليق بالمستخدم (كل تعليق ينتمي لمستخدم)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * علاقة التعليق بالكتاب (كل تعليق ينتمي لكتاب معين)
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    /**
     * 🔥 التعديل الثاني: علاقة جلب الردود (واحد إلى متعدد ذاتي)
     * جلب جميع الردود التابعة لهذا التعليق الحالي
     */
    public function replies()
    {
        return $this->hasMany(BookComment::class, 'parent_id');
    }

    /**
     * 🔥 التعديل الثالث (اختياري وممتاز): علاقة جلب التعليق الأب (متعدد إلى واحد ذاتي)
     * إذا كنت تريد معرفة التعليق الأصلي الذي تم الرد عليه
     */
    public function parent()
    {
        return $this->belongsTo(BookComment::class, 'parent_id');
    }
}