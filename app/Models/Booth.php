<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        'location_description',
        'publisher_id',
        'fair_edition_id',
        'hall_id'
    ];

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    public function fairEdition()
    {
        return $this->belongsTo(FairEdition::class, 'fair_edition_id');

    }
    public function hall()
    {
        return $this->belongsTo(Hall::class, 'hall_id');
        // ملاحظة: إذا كان اسم الحقل بالمخطط هو Hallhall_id استبدل 'hall_id' به
    }

    /**
     * الجناح الواحد يمكن أن يستضيف العديد من الفعاليات (واحد إلى متعدد)
     */
    public function events()
    {
        return $this->hasMany(Event::class, 'booth_id');
    }
}