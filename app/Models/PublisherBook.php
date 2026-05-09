<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Publisher;

class PublisherBook extends Model
{
    use HasFactory;

    protected $table = 'publisher_book';
    public $timestamps = false;

    protected $fillable = [
        'book_id',
        'publisher_id',
        'publish_date',
        'edition'
    ];

    // ================== العلاقات ==================

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }
}