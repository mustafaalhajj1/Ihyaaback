<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    public $timestamps = false;

    
    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

  
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

 
    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }
}