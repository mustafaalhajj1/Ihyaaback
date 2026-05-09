<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\FairEdition;
use App\Models\Publisher;
use App\Models\Booth;

class FairEditionPublisher extends Model
{
    use HasFactory;

    protected $table = 'fair_edition_publisher';
    public $timestamps = false;

    protected $fillable = [
        'edition_id',
        'publisher_id',
        'booth_number',
        'status',
        'attachments',
        'contractBooking_date',
        'fair_edition_id'
        
    ];

    // ================== العلاقات ==================

    public function fairEdition()
    {
        return $this->belongsTo(FairEdition::class, 'edition_id');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    public function booth()
    {
        return $this->belongsTo(Booth::class, 'booth_id');
    }
}