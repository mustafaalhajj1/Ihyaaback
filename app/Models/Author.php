<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Event;

class Author extends Model
{
    use HasFactory;

    protected $table = 'authors';
   
    public $timestamps = false;

    protected $fillable = [
        'name',
        'nationality',
        'bio',
        'birth_date',
        'death_date',
        'image_path',
        'gender'
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_author', 'author_id', 'book_id');
    }
        public function events()
    {
        return $this->belongsToMany(Event::class, 'event_author', 'author_id', 'event_id')
                    ->withPivot('participation_time', 'status');
    }
}