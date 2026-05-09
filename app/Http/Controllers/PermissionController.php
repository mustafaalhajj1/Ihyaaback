<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Http\Resources\PermissionResource;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // عرض كل الصلاحيات المتاحة في النظام
    public function index()
    {
        $permissions = Permission::all();
        return PermissionResource::collection($permissions);
    }

    // عرض صلاحية معينة (اختياري)
    public function show(Permission $permission)
    {
        return new PermissionResource($permission);
    }
}