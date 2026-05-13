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
        // جلب اسم الدور وتحويله لحروف صغيرة (كما فعلتِ سابقاً)
        $userRoleName = strtolower(trim($user->role->role_name ?? ''));

        // التأكد إذا كان دور المستخدم موجود ضمن الأدوار المسموح لها بالدخول
        if (!in_array($userRoleName, $roles)) {
            return response()->json([
                'status' => false,
                'message' => 'عذراً، ليس لديك الصلاحية للقيام بهذا الإجراء.'
            ], 403);
        }

        return $next($request);
    }
}