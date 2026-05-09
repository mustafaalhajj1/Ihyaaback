<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Booth;
use App\Models\User;
use App\Models\FairEdition;


class Publisher extends Model
{
    use HasFactory;

    protected $table = 'publishers';
    
    public $timestamps = false;

    protected $fillable = [
        'description',
        'english_name',
        'arabic_name',
        'license_number',
        'email'
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'publisher_book', 'publisher_id', 'book_id');
    }

    public function booths()
    {
        return $this->hasMany(Booth::class, 'publisher_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_publisher', 'publisher_id', 'user_id')
                    ->withPivot('assignment_date');
    }

    public function fairEditions()
    {
        return $this->belongsToMany(FairEdition::class, 'fair_edition_publisher', 'publisher_id', 'edition_id')
                    ->withPivot('status', 'attachments');
    }
}