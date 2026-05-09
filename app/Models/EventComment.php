<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Event;

class EventComment extends Model
{
    use HasFactory;

    protected $table = 'event_comments';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'event_id',
        'content',
        'created_at'
    ];

    // ================== العلاقات ==================

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}