<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Permission;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';
    
    public $timestamps = false;

    protected $fillable = [
        'role_name',
        'description'
    ];

    // ================== العلاقات ==================

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission', 'role_id', 'permission_id')
                    ->withPivot('is_granted', 'granted_at');
    }
}