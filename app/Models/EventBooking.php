<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Event;

class EventBooking extends Model
{
    use HasFactory;

    protected $table = 'event_bookings';
    
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'event_id',
        'booking_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}