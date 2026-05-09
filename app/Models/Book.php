<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';
   
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'publication_year',
        'language'
    ];

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_author', 'book_id', 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_category', 'book_id', 'category_id');
    }

    public function publishers()
    {
        return $this->belongsToMany(Publisher::class, 'publisher_book', 'book_id', 'publisher_id');
    }
}