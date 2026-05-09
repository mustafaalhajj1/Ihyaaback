<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Role;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permissions';
    
    public $timestamps = false;

    protected $fillable = [
        'permission_name',
        'description'
    ];

    // ================== العلاقات ==================

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission', 'permission_id', 'role_id');
    }
}