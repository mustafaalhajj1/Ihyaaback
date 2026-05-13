<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Event;
use App\Models\Booth;
use App\Models\Publisher;

class FairEdition extends Model
{
    use HasFactory;

    protected $table = 'fair_Editions';
    
    public $timestamps = false;

    protected $fillable = [
        'start_date',
        'end_date',
        'location_details',
        'theme',
        'status',
        'map_url'
    ];


    public function events()
    {
        return $this->hasMany(Event::class, 'fair_edition_id');
    }

    public function booths()
    {
        return $this->hasMany(Booth::class, 'fair_edition_id');
    }

    public function publishers()
    {
        return $this->belongsToMany(Publisher::class, 'fair_edition_publisher', 'fair_edition_id', 'publisher_id')
                    ->withPivot('status', 'attachments');
    }
}