<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Author;

class BookAuthor extends Model
{
    use HasFactory;

    protected $table = 'book_author';
    public $timestamps = false;

    protected $fillable = [
        'book_id',
        'author_id',
        'contribution_type'
    ];

    // ================== العلاقات ==================

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
}