<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use App\Http\Resources\HallResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HallController extends Controller
{
    // عرض كل القاعات للجمهور
    public function index()
    {
        $halls = Hall::withCount(['booths', 'events'])->get();
        return HallResource::collection($halls);
    }

    // عرض قاعة واحدة للجمهور
    public function show(Hall $hall)
    {
        return new HallResource($hall->loadCount(['booths', 'events']));
    }

    // تحديث القاعة (للأدمن فقط)
    public function update(Request $request, Hall $hall): JsonResponse
    {
        $validated = $request->validate([
            'name'                 => 'sometimes|string|max:255',
            'Location_description' => 'sometimes|string|max:255',
        ]);

        $hall->update($validated);

        return response()->json([
            'message' => 'تم تحديث بيانات القاعة بنجاح',
            'data'    => new HallResource($hall)
        ]);
    }
}