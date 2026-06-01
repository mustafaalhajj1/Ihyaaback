<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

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
            ], 403); // 403 Forbidden
        }

        // بناء الاستعلام الأساسي وتحميل علاقة الدور مسبقاً (Eager Loading) لمنع مشكلة N+1
        $query = User::with('role');

        // البحث النصي المدمج (بالاسم أو الإيميل) مع تسوية الحروف العربية للاسم
        $query->when($request->search, function ($q, $search) {
            
            // تهيئة نمط تسوية الحروف العربية للاسم لتتخطى الفروقات الإملائية للهمزات
            $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $search);
            $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
            $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

            // تجميع الشرطين معاً لحماية بقية فلاتر الاستعلام (Query Grouping)
            $q->where(function ($inner) use ($search, $regexPattern) {
                $inner->where('name', 'REGEXP', $regexPattern)
                      ->orWhere('email', 'like', "%{$search}%");
            });
        });

        // الفلترة حسب الرتبة (Role ID) مثل: 2 للناشرين، 3 للزوار
        $query->when($request->role_id, function ($q, $roleId) {
            $q->where('role_id', $roleId);
        });

        // الترتيب من الحسابات الأحدث للأقدم وتطبيق الترقيم (Pagination)
        $users = $query->orderBy('id', 'desc')->paginate(15);

        // إرجاع النتائج عبر الـ Resource بتنسيق JSON الموحد مع بيانات الترقيم
        return response()->json([
            'status' => true,
            'data'   => UserResource::collection($users)->response()->getData(true)
        ], 200);
    }

    /**
     * 2. تسجيل الناشر (Publisher - role_id = 2)
     */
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

    /**
     * 3. تسجيل الزائر (Visitor - role_id = 3)
     */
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

    /**
     * 4. تسجيل الدخول
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'confirmPassword' => 'required|same:password'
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

    /**
     * 5. تحديث البيانات (حماية الملكية)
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
     * 6. حذف مستخدم (حماية الملكية)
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