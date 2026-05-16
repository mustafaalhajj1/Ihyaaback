<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = Auth::user();
        
        // 1. جلب اسم الدور وتحويله لحروف صغيرة
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // 2. تحويل مصفوفة الأدوار القادمة من الـ Routes كلها إلى حروف صغيرة أيضاً
        $lowercaseRoles = array_map('strtolower', $roles);

        // 3. المقارنة الآن أصبحت آمنة وغير حساسة لحالة الأحرف
        if (!in_array($userRoleName, $lowercaseRoles)) {
            return response()->json([
                'status' => false,
                'message' => 'عذراً، ليس لديك الصلاحية للقيام بهذا الإجراء.'
            ], 403);
        }

        return $next($request);
    }
}