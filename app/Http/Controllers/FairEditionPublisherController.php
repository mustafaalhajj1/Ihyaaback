<?php

namespace App\Http\Controllers;

use App\Models\FairEditionPublisher;
use App\Http\Requests\StoreFairEditionPublisherRequest;
use App\Http\Requests\UpdateFairEditionPublisherRequest;
use App\Http\Resources\FairEditionPublisherResource;
use Illuminate\Http\JsonResponse;

class FairEditionPublisherController extends Controller
{
    /**
     * عرض قائمة بكل الناشرين المشاركين في كل الدورات (للأدمن فقط)
     */
    public function index()
    {
        // جلب البيانات مع العلاقات الأساسية لضمان ظهور الأسماء في الـ Response
        $data = FairEditionPublisher::with(['publisher', 'fairEdition'])->get();
        return FairEditionPublisherResource::collection($data);
    }

    /**
     * ربط ناشر بدورة معينة يدوياً بواسطة الأدمن
     */
    public function store(StoreFairEditionPublisherRequest $request): JsonResponse
    {
        // بما أن الأدمن هو من يضيف، نأخذ البيانات الموثقة من الـ Request مباشرة
        $record = FairEditionPublisher::create($request->validated());

        return response()->json([
            'message' => 'تم ربط الناشر بالدورة بنجاح بواسطة المسؤول',
            'data'    => new FairEditionPublisherResource($record->load(['publisher', 'fairEdition']))
        ], 201);
    }

    /**
     * عرض تفاصيل سجل مشاركة محدد
     */
    public function show(FairEditionPublisher $fairEditionPublisher)
    {
        return new FairEditionPublisherResource($fairEditionPublisher->load(['publisher', 'fairEdition']));
    }

    /**
     * تحديث بيانات المشاركة (مثل رقم الجناح أو الحالة) بواسطة الأدمن
     */
    public function update(UpdateFairEditionPublisherRequest $request, FairEditionPublisher $fairEditionPublisher): JsonResponse
    {
        $fairEditionPublisher->update($request->validated());

        return response()->json([
            'message' => 'تم تحديث بيانات المشاركة بنجاح',
            'data'    => new FairEditionPublisherResource($fairEditionPublisher->load(['publisher', 'fairEdition']))
        ]);
    }

    /**
     * إلغاء مشاركة ناشر من دورة معينة (حذف السجل)
     */
    public function destroy(FairEditionPublisher $fairEditionPublisher): JsonResponse
    {
        $fairEditionPublisher->delete();
        return response()->json(['message' => 'تم إلغاء مشاركة الناشر وحذف السجل بنجاح']);
    }
}