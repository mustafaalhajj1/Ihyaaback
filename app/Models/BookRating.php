<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Book;

class BookRating extends Model
{
    use HasFactory;

    protected $table = 'book_Ratings';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'book_id',
        'rating_value',
        'created_at'
    ];

    // ================== العلاقات ==================

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}