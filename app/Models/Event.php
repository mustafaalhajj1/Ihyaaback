<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
    
    // تفعيل التايمستامب إذا كان جدولك يحتوي على created_at و updated_at
    // وإذا لم يكن يحتوي عليها اتركها false كما هي
    public $timestamps = false;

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
        'type' 
    ];

    /**
     * الـ Casting الذكي المعدل:
     * نترك الحقول كـ date و datetime ليقوم لارافيل بتحويلها إلى كائنات Carbon تلقائياً.
     * هذا يتيح لـ EventResource استخدام دالة ->format() مباشرة بدون أي تعارض.
     */
    protected $casts = [
        'date'         => 'date',
        'time'         => 'datetime',
        'num_of_seats' => 'integer',
    ];

    /**
     * قائمة الأنواع المتاحة للفعاليات (Enum Values)
     */
    public static $types = [
        'سياسية',
        'تاريخية',
        'شعرية',
        'مسرح أطفال',
        'توقيع كتب',
        'متنوعة'
    ];

    /**
     * علاقة الفعالية مع جدول الحجوزات الوسيط
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(EventBooking::class, 'event_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'event_booking', 'event_id', 'user_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(EventRating::class, 'event_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(EventComment::class, 'event_id');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'event_author', 'event_id', 'author_id')
                    ->withPivot('participation_time', 'status');
    }

    public function fairEdition(): BelongsTo
    {
        return $this->belongsTo(FairEdition::class, 'fair_edition_id');
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function booth(): BelongsTo
    {
        return $this->belongsTo(Booth::class, 'booth_id');
    }
}