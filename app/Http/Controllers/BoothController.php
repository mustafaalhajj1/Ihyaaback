<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Http\Resources\BoothResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BoothController extends Controller
{
    // عرض الكل (متاح للجميع)
    public function index()
    {
        $booths = Booth::with(['publisher', 'fairEdition'])->get();
        return BoothResource::collection($booths);
    }

    // عرض جناح واحد (متاح للجميع)
    public function show(Booth $booth)
    {
        return new BoothResource($booth->load(['publisher', 'fairEdition']));
    }

    // تحديث الجناح (للأدمن فقط عبر الـ Middleware في الراوت)
    public function update(Request $request, Booth $booth): JsonResponse
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'location_description' => 'sometimes|string|max:255',
            'publisher_id'         => 'sometimes|exists:publishers,id',
            'fair_edition_id'      => 'sometimes|exists:fair_editions,id',
            'hall_id'              => 'sometimes|exists:halls,id',
        ]);

        $booth->update($validated);

        return response()->json([
            'message' => 'تم تحديث بيانات الجناح بنجاح',
            'data'    => new BoothResource($booth->load(['publisher', 'fairEdition']))
        ]);
    }
}