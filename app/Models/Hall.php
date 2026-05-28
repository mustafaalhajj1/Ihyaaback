<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;


use App\Models\Event;
use App\Models\Booth;


class Hall extends Model
{
    use HasFactory;

    protected $table = 'halls';
    
    public $timestamps = false;

    protected $fillable = [
        'name',
        'Location_description'
    ];

    // ================== العلاقات الاحترافية ==================

    /**
     * القاعة الواحدة تحتوي على العديد من الفعاليات
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'hall_id');
    }

    /**
     * القاعة الواحدة تحتوي على العديد من الأجنحة (مهم جداً لعرض الخريطة التفاعلية)
     */
    public function booths(): HasMany
    {
        return $this->hasMany(Booth::class, 'hall_id');
    }
}