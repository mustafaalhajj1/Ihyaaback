<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * 1. عرض المستخدمين والبحث فيها (خاص بالأدمن فقط)
     */
    public function index(Request $request)
    {
        // جدار الحماية: التحقق من أن المستخدم مسجل دخول ويمتلك دور المسؤول (Admin)
        $currentUser = Auth::user()->load('role');
        $userRoleName = strtolower(trim($currentUser->role->role_name ?? ''));

        if ($userRoleName !== 'admin') {
            return response()->json([
                'status'  => false,
                'message' => 'عذراً، لا تمتلك الصلاحيات الكافية للوصول إلى لوحة إدارة المستخدمين.'
            ], 403); 
        }

        // بناء الاستعلام الأساسي وتحميل علاقة الدور مسبقاً لمنع مشكلة N+1
        $query = User::with('role');

        // البحث النصي المدمج (بالاسم أو الإيميل) مع تسوية الحروف العربية للاسم
        $query->when($request->search, function ($q, $search) {
            
            // تهيئة نمط تسوية الحروف العربية للاسم لتتخطى الفروقات الإملائية للهمزات
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $search);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

            $q->where(function ($inner) use ($search, $regexPattern) {
                $inner->where('name', 'REGEXP', $regexPattern)
                      ->orWhere('email', 'like', "%{$search}%");
            });
        });

        // الفلترة حسب الرتبة (Role ID) مثل: 2 للناشرين، 3 للزوار
        $query->when($request->role_id, function ($q, $roleId) {
            $q->where('role_id', $roleId);
        });

        // الترتيب وتطبيق الترقيم (Pagination)
        $users = $query->orderBy('id', 'desc')->paginate(15);

        return response()->json([
            'status' => true,
            'data'   => UserResource::collection($users)->response()->getData(true)
        ], 200);
    }

    /**
     * 2. تسجيل الناشر (Publisher - role_id = 2) - [تم التعديل للعمل بـ Validator مباشر]
     */
    public function store(Request $request)
    {
        // التحقق المباشر لضمان مرونة استقبال البيانات من الفرونت إند
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // يتطلب وجود password_confirmation في طلب الفرونت إند
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // إنشاء الناشر وتثبيت رتبته (role_id = 2)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => 2 // ثابت للناشرين في النظام لديك
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'       => true,
            'message'      => 'تم تسجيل الناشر بنجاح',
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'data'         => new UserResource($user->load('role'))
        ], 201);
    }

    /**
     * 3. تسجيل الزائر (Visitor - role_id = 3)
     */
    public function registerVisitor(Request $request)
    {
        // التحقق المباشر لضمان المرونة والتكامل مع واجهات العرض المختلفة
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // يتوقع وجود password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3 // ثابت للزوار
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'   => true,
            'message' => 'تم تسجيل الزائر بنجاح',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'data'     => new UserResource($user->load('role'))
        ], 201);
    }

    /**
     * 4. تسجيل الدخول
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // جلب المستخدم مع الرتبة والناشر فوراً
        $user = User::with(['role', 'publishers'])->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'بيانات الدخول غير صحيحة، يرجى التأكد من البريد الإلكتروني وكلمة المرور.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'data' => new UserResource($user)
        ], 200);
    }

    /**
     * 5. تسجيل الخروج
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'status' => true,
                'message' => 'تم تسجيل الخروج بنجاح'
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'المستخدم غير مسجل دخول بالفعل.'
        ], 401);
    }

    /**
     * 6. تحديث البيانات (حماية الملكية)
     */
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

    /**
     * 7. حذف مستخدم (حماية الملكية)
     */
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