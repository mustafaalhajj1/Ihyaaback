<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Event;
use App\Models\Author;

class EventAuthor extends Model
{
    use HasFactory;

    protected $table = 'event_author';
    public $timestamps = false;

    protected $fillable = [
        'event_id',
        'author_id',
        'participation_time',
        'status'
    ];

    // ================== العلاقات ==================

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
}