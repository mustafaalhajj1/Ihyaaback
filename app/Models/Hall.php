<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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

    // ================== العلاقات ==================

    public function events()
    {
        return $this->hasMany(Event::class, 'hall_id');
    }

    public function booths()
    {
        return $this->hasMany(Booth::class, 'hall_id');
    }
}