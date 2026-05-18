<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Role;
use App\Models\Permission;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'role_permission';
    public $timestamps = false;

    protected $fillable = [
        'role_id',
        'permission_id',
        'is_granted',
        'granted_at'
    ];

    // ================== العلاقات المضافة ==================

    /**
     * السجل في جدول الكسر ينتمي إلى دور محدد (Role)
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
        
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id');
    }
}