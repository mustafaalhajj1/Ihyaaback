<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Book;
use App\Models\Event; // [إضافة] استدعاء موديل الفعاليات
use App\Models\EventBooking;
use App\Models\EventRating;
use App\Models\BookRating;
use App\Models\EventComment;
use App\Models\BookComment;
use App\Models\Notification;
use App\Models\Publisher;
use App\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'contact_info',
        'role_id',
        'publisher_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ================== العلاقات ==================

    /**
     * [العلاقة الناقصة المضافة]
     * الفعاليات التي قام هذا المستخدم (الأدمن) بإنشائها
     */
    public function events()
    {
        return $this->hasMany(Event::class, 'user_id'); 
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function bookings()
    {
        return $this->hasMany(EventBooking::class, 'user_id');
    }

    public function favoriteBooks()
    {
        return $this->belongsToMany(Book::class, 'favorite', 'user_id', 'book_id');
    }

    public function eventRatings()
    {
        return $this->hasMany(EventRating::class, 'user_id');
    }

    public function bookRatings()
    {
        return $this->hasMany(BookRating::class, 'user_id');
    }

    public function eventComments()
    {
        return $this->hasMany(EventComment::class, 'user_id');
    }

    public function bookComments()
    {
        return $this->hasMany(BookComment::class, 'user_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function publishers()
    {
        return $this->belongsToMany(Publisher::class, 'user_publisher', 'user_id', 'publisher_id')
                    ->withPivot('assignment_date');
    }


/**
 * علاقة الناشر بالكتب التي قام بإضافتها
 */
/**
 * علاقة الناشر بالكتب (متعدد إلى متعدد عبر الجدول الوسيط)
 */
    public function books()
    {
    return $this->belongsToMany(Book::class, 'publisher_book', 'publisher_id', 'book_id');
    }



}