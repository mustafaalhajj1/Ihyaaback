<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\User;
use App\Models\EventRating;
use App\Models\EventComment;
use App\Models\Author;
use App\Models\FairEdition;
use App\Models\Hall;  
use App\Models\Booth;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';
    
    public $timestamps = false;

    // تم إضافة حقل الـ 'type' هنا لكي يسمح لارافيل بحفظه وتعديله
    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'hall_name',
        'num_of_seats',
        'user_id',
        'fair_edition_id',
        'booth_id',
        'hall_id',
        'type' // الحقل المخصص لنوع الفعالية المضاف حديثاً
    ];

    /**
     * قائمة الأنواع المتاحة للفعاليات (Enum Values) للرجوع إليها في ملفات الـ Requests أو الـ Validation
     */
    public static $types = [
        'سياسية',
        'تاريخية',
        'شعرية',
        'مسرح أطفال',
        'توقيع كتب',
        'متنوعة'
    ];

    public function bookings()
    {
        return $this->hasMany(EventBooking::class, 'event_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'event_booking', 'event_id', 'user_id');
    }

    public function ratings()
    {
        return $this->hasMany(EventRating::class, 'event_id');
    }

    public function comments()
    {
        return $this->hasMany(EventComment::class, 'event_id');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'event_author', 'event_id', 'author_id')
                    ->withPivot('participation_time', 'status');
    }

    public function fairEdition()
    {
        return $this->belongsTo(FairEdition::class, 'fair_edition_id');
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function booth()
    {
        return $this->belongsTo(Booth::class, 'booth_id');
    }
}




