<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Category;

class BookCategory  extends Model
{
    use HasFactory;

    protected $table = 'book_category';
    public $timestamps = false;

    protected $fillable = [
        'book_id',
        'category_id',
        'is_active',
        'english_name',
        'arabic_name'
    ];

    // ================== العلاقات ==================

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}