<?php

namespace App\Http\Controllers;

use App\Models\FairEditionPublisher;
use App\Http\Requests\StoreFairEditionPublisherRequest;
use App\Http\Requests\UpdateFairEditionPublisherRequest;
use App\Http\Resources\FairEditionPublisherResource;
use Illuminate\Http\JsonResponse;

class FairEditionPublisherController extends Controller
{
    public function index()
    {
        $data = FairEditionPublisher::with(['publisher', 'fairEdition'])->get();
        return FairEditionPublisherResource::collection($data);
    }

    public function store(StoreFairEditionPublisherRequest $request): JsonResponse
    {
        $record = FairEditionPublisher::create($request->validated());

        return response()->json([
            'message' => 'Record created successfully',
            'data'    => new FairEditionPublisherResource($record)
        ], 201);
    }

    public function show(FairEditionPublisher $fairEditionPublisher)
    {
        return new FairEditionPublisherResource($fairEditionPublisher->load(['publisher', 'fairEdition']));
    }

    public function update(UpdateFairEditionPublisherRequest $request, FairEditionPublisher $fairEditionPublisher): JsonResponse
    {
        $fairEditionPublisher->update($request->validated());

        return response()->json([
            'message' => 'Record updated successfully',
            'data'    => new FairEditionPublisherResource($fairEditionPublisher)
        ]);
    }

    public function destroy(FairEditionPublisher $fairEditionPublisher): JsonResponse
    {
        $fairEditionPublisher->delete();
        return response()->json(['message' => 'Record deleted successfully']);
    }
}