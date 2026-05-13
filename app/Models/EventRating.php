<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Event;

class EventRating extends Model
{
    use HasFactory;

    protected $table = 'event_ratings';
    // أخبر لارافيل أننا لا نملك updated_at لكي لا يحاول البحث عنه
    const UPDATED_AT = null;
    
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'event_id',
        'rating_value',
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