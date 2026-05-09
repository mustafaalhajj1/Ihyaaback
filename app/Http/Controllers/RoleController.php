<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Http\Resources\RoleResource;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return response()->json([
            'status' => true,
            'data'   => RoleResource::collection($roles)
        ]);
    }

    public function store(StoreRoleRequest $request)
    {
        $role = Role::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'Role created successfully',
            'data' => new RoleResource($role)
        ], 201);
    }

    public function show($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return response()->json([
            'status' => true,
            'data' => new RoleResource($role)
        ]);
    }

    public function update(UpdateRoleRequest $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->update($request->validated());
        
        return response()->json([
            'status' => true,
            'message' => 'Role updated successfully',
            'data' => new RoleResource($role)
        ]);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        
        // فك الارتباط بالصلاحيات قبل حذف الدور
        $role->permissions()->detach();
        
        $role->delete();

        return response()->json([
            'status' => true,
            'message' => 'Role deleted successfully'
        ]);
    }
}