<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Http\Requests\StoreHallRequest;
use App\Http\Requests\UpdateHallRequest;
use App\Http\Resources\HallResource;
use Illuminate\Http\JsonResponse;

class HallController extends Controller
{
    // عرض كل القاعات مع إحصائيات سريعة
    public function index()
    {
        $halls = Hall::withCount(['booths', 'events'])->get();
        return HallResource::collection($halls);
    }

    // إضافة قاعة جديدة
    public function store(StoreHallRequest $request): JsonResponse
    {
        $hall = Hall::create($request->validated());
        return response()->json([
            'message' => 'تم إنشاء القاعة بنجاح',
            'data'    => new HallResource($hall)
        ], 201);
    }

    // تحديث بيانات القاعة
    public function update(UpdateHallRequest $request, Hall $hall): JsonResponse
    {
        $hall->update($request->validated());
        return response()->json([
            'message' => 'تم تحديث القاعة بنجاح',
            'data'    => new HallResource($hall)
        ]);
    }

    // عرض تفاصيل قاعة واحدة
    public function show(Hall $hall)
    {
        return new HallResource($hall->loadCount(['booths', 'events']));
    }

    // حذف القاعة
    public function destroy(Hall $hall)
    {
        $hall->delete();
        return response()->json(['message' => 'تم حذف القاعة بنجاح']);
    }
}