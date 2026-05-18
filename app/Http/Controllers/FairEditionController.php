<?php

namespace App\Http\Controllers;

use App\Models\FairEdition;
use App\Http\Requests\StoreFairEditionRequest;
use App\Http\Requests\UpdateFairEditionRequest;
use App\Http\Resources\FairEditionResource;
use Illuminate\Http\JsonResponse;

class FairEditionController extends Controller
{
    // ملاحظة: حذفنا الـ __construct والـ middleware من هنا لمنع الـ Error
    
    public function index()
    {
        $editions = FairEdition::withCount(['booths', 'events'])->get();
        return FairEditionResource::collection($editions);
    }

    public function store(StoreFairEditionRequest $request): JsonResponse
    {
        $edition = FairEdition::create($request->validated());
        return response()->json([
            'message' => 'Fair edition created successfully',
            'data'    => new FairEditionResource($edition)
        ], 201);
    }

    public function update(UpdateFairEditionRequest $request, FairEdition $fairEdition): JsonResponse
    {
        $fairEdition->update($request->validated());
        return response()->json([
            'message' => 'Fair edition updated successfully',
            'data'    => new FairEditionResource($fairEdition)
        ]);
    }

    public function show(FairEdition $fairEdition)
    {
        return new FairEditionResource($fairEdition->loadCount(['booths', 'events']));
    }

    public function destroy(FairEdition $fairEdition): JsonResponse
    {
        $fairEdition->delete();
        return response()->json(['message' => 'Fair edition deleted successfully']);
    }
}