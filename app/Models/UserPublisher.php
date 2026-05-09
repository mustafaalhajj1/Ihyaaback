<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\Publisher;

class UserPublisher extends Model
{
    use HasFactory;

    protected $table = 'user_publisher';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'publisher_id',
        'assignment_date'
    ];

    // ================== العلاقات ==================

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }
}