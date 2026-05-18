<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Http\Resources\BoothResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BoothController extends Controller
{
    /**
     * عرض جميع الأجنحة والتحقق من صلاحيات البحث والفلترة بدقة مع تسوية الحروف
     */
    public function index(Request $request)
    {
        // 1. التعرف على المستخدم الحالي (إذا كان مسجلاً ولديه توكن عبر سانكتوم)
        $user = auth('sanctum')->user();
        $userRoleName = $user ? strtolower(trim($user->role->role_name ?? '')) : 'guest';

        // 2. بناء الاستعلام الأساسي وتحميل العلاقات مسبقاً (Eager Loading) لمنع مشكلة N+1
        $query = Booth::with(['publisher', 'fairEdition', 'hall']);

        // 3. [حماية] الفلترة حسب الحالة (Available / Reserved) -> للأدمن والناشر فقط
        if ($request->filled('status')) {
            if (in_array($userRoleName, ['admin', 'publisher'])) {
                $status = strtolower(trim($request->status));
                if ($status === 'available') {
                    // الجناح فارغ يعني لا يوجد دار نشر مرتبطة به بعد
                    $query->whereNull('publisher_id');
                } elseif ($status === 'reserved') {
                    // الجناح محجوز يعني مرتبط بدار نشر
                    $query->whereNotNull('publisher_id');
                }
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'عذراً، صلاحية فلترة الأجنحة حسب الحالة (فارغ/محجوز) مخصصة فقط للإدارة والناشرين.'
                ], 403);
            }
        }

        // 4. [تعديل] البحث باسم دار النشر وتوجيهه إلى حقل arabic_name -> للأدمن، الناشر، والزائر المسجل
        if ($request->filled('publisher_name')) {
            if (in_array($userRoleName, ['admin', 'publisher', 'visitor'])) {
                
                $publisherName = $request->publisher_name;

                // تطبيق نمط التعابير النمطية لتسوية الهمزات، التاء المربوطة، والألف المقصورة
                $regexPattern = preg_replace('/[أاإآ]/u', '[أاإآ]', $publisherName);
                $regexPattern = preg_replace('/[ةه]/u', '[ةه]', $regexPattern);
                $regexPattern = preg_replace('/[ىي]/u', '[ىي]', $regexPattern);

                // الدخول لجدول الناشرين والبحث في حقل arabic_name لتجنب خطأ الـ Column not found
                $query->whereHas('publisher', function ($inner) use ($regexPattern) {
                    $inner->where('arabic_name', 'REGEXP', $regexPattern);
                });

            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'عذراً، يجب تسجيل الدخول أولاً لتتمكن من البحث عن مواقع دور النشر على الخريطة.'
                ], 401);
            }
        }

        // 5. فلترة إضافية عامة: الفلترة حسب القاعة (متاحة للجميع لتصفح الخريطة العام)
        $query->when($request->hall_id, function ($q, $hallId) {
            $q->where('hall_id', $hallId);
        });

        // 6. الترتيب والترقيم (Pagination) لضمان الأداء العالي للسيرفر بدلاً من get() المطلقة
        $booths = $query->orderBy('id', 'asc')->paginate(15);

        // 7. إرجاع النتائج بالتنسيق الموحد عبر الـ Resource مع بيانات الترقيم كاملة
        return response()->json([
            'status' => true,
            'data'   => BoothResource::collection($booths)->response()->getData(true)
        ], 200);
    }

    /**
     * عرض جناح واحد (متاح للجميع)
     */
    public function show(Booth $booth)
    {
        return new BoothResource($booth->load(['publisher', 'fairEdition', 'hall']));
    }

    /**
     * تحديث الجناح (للأدمن فقط عبر الـ Middleware في الراوت)
     */
    public function update(Request $request, Booth $booth): JsonResponse
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'location_description' => 'sometimes|string|max:255',
            'publisher_id'         => 'sometimes|nullable|exists:publishers,id', // السماح بـ nullable لتفريغ الجناح
            'fair_edition_id'      => 'sometimes|exists:fair_editions,id',
            'hall_id'              => 'sometimes|exists:halls,id',
        ]);

        $booth->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'تم تحديث بيانات الجناح بنجاح',
            'data'    => new BoothResource($booth->load(['publisher', 'fairEdition', 'hall']))
        ], 200);
    }
}