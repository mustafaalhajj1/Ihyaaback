<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Http\Requests\StoreBoothRequest;
use App\Http\Requests\UpdateBoothRequest;
use App\Http\Resources\BoothResource;
use Illuminate\Http\JsonResponse;

class BoothController extends Controller
{
    // عرض جميع الأجنحة
    public function index()
    {
        $booths = Booth::with(['publisher', 'fairEdition'])->get();
        return BoothResource::collection($booths);
    }

    // إضافة جناح (Store)
    public function store(StoreBoothRequest $request): JsonResponse
    {
        $booth = Booth::create($request->validated());
        return response()->json([
            'message' => 'تم إنشاء الجناح بنجاح',
            'data'    => new BoothResource($booth->load(['publisher', 'fairEdition']))
        ], 201);
    }

    // تحديث جناح (Update)
    public function update(UpdateBoothRequest $request, Booth $booth): JsonResponse
    {
        $booth->update($request->validated());
        return response()->json([
            'message' => 'تم تحديث بيانات الجناح بنجاح',
            'data'    => new BoothResource($booth->load(['publisher', 'fairEdition']))
        ]);
    }

    // عرض جناح واحد
    public function show(Booth $booth)
    {
        return new BoothResource($booth->load(['publisher', 'fairEdition']));
    }

    // حذف جناح
    public function destroy(Booth $booth)
    {
        $booth->delete();
        return response()->json(['message' => 'تم حذف الجناح بنجاح']);
    }
}