<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Publisher;
use App\Models\FairEdition;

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
}