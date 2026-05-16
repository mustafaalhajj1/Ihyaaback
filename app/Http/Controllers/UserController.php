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
    // 1. عرض المستخدمين (للأدمن فقط - يفضل حمايتها في api.php)
    public function index()
    {
        $users = User::with('role')->get();
        return response()->json([
            'status' => true,
            'data'   => UserResource::collection($users)
        ]);
    }

    // 2. تسجيل الناشر (Publisher - role_id = 2)
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']); 
        $data['role_id'] = 2; // ثابت للناشرين

        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'   => true,
            'message' => 'تم تسجيل الناشر بنجاح',
            'access_token' => $token,
            'data'     => new UserResource($user->load('role')) // تحميل الرتبة في الرد
        ], 201);
    }

    // 3. تسجيل الزائر (Visitor - role_id = 3)
    public function registerVisitor(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']); 
        $data['role_id'] = 3; // ثابت للزوار

        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'   => true,
            'message' => 'تم تسجيل الزائر بنجاح',
            'access_token' => $token,
            'data'     => new UserResource($user->load('role'))
        ], 201);
    }

    // 4. تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // جلب المستخدم مع الرتبة فوراً
        $user = User::with('role')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'access_token' => $token,
            'data' => new UserResource($user)
        ]);
    }

    // 5. تحديث البيانات (حماية الملكية)
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        // أمان: منع المستخدم من تعديل بيانات غيره إلا إذا كان أدمن
        if (auth()->id() !== $user->id && auth()->user()->role->role_name !== 'admin') {
            return response()->json(['message' => 'غير مصرح لك بتعديل هذا المستخدم'], 403);
        }

        $data = $request->validated();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث البيانات بنجاح',
            'data' => new UserResource($user->load('role'))
        ]);
    }

    // 6. حذف مستخدم (حماية الملكية)
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // أمان: لا يحذف الحساب إلا صاحبه أو الأدمن
        if (auth()->id() !== $user->id && auth()->user()->role->role_name !== 'admin') {
            return response()->json(['message' => 'لا تملك صلاحية حذف هذا الحساب'], 403);
        }

        $user->favoriteBooks()->detach();
        $user->publishers()->detach();
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    }
}