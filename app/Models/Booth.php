<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Publisher;
use App\Models\FairEdition;
use App\Models\Hall;  
use App\Models\Event;


class Booth extends Model
{
    use HasFactory;

    protected $table = 'booths';
    
    public $timestamps = false;

    protected $fillable = [
        'booth_number',         // رقم الجناح (مثال: A1, B3) إذا كان موجوداً بجدولك
        'location_description', // وصف الموقع
        'publisher_id',
        'fair_edition_id',
        'hall_id',
        'x_coordinate',         // إحداثيات الخريطة (إن وجدت)
        'y_coordinate'          // إحداثيات الخريطة (إن وجدت)
    ];

    /**
     * الجناح ينتمي لدار نشر واحدة
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    /**
     * الجناح ينتمي لدورة معرض معينة
     */
    public function fairEdition(): BelongsTo
    {
        return $this->belongsTo(FairEdition::class, 'fair_edition_id');
    }

    /**
     * الجناح يقع داخل قاعة محددة
     */
    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    /**
     * الجناح الواحد يمكن أن يستضيف العديد من الفعاليات
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'booth_id');
    }
}