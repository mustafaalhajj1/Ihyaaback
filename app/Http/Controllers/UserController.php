<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. عرض قائمة المستخدمين (للمدير)
    public function index()
    {
        $users = User::with('role')->get();
        return response()->json([
            'status' => true,
            'data'   => UserResource::collection($users)
        ]);
    }

    // 2. إنشاء مستخدم جديد (التسجيل / Register)
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']); // تشفير كلمة المرور
        
        $user = User::create($data);
        
        // إنشاء التوكن فوراً عند التسجيل
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'User created/registered successfully',
            'access_token' => $token,
            'data'    => new UserResource($user)
        ], 201);
    }

    // 3. تسجيل الدخول (Login)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'access_token' => $token,
            'data' => new UserResource($user)
        ]);
    }

    // 4. عرض بيانات مستخدم معين
    public function show($id)
    {
        $user = User::with(['role', 'favoriteBooks'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data' => new UserResource($user)
        ]);
    }

    // 5. تحديث بيانات المستخدم
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return response()->json([
            'status' => true,
            'message' => 'User updated successfully',
            'data' => new UserResource($user)
        ]);
    }

    // 6. حذف مستخدم
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->favoriteBooks()->detach();
        $user->publishers()->detach();
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}