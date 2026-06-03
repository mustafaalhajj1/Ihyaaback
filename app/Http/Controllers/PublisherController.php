<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Http\Resources\PublisherResource;
use App\Http\Requests\StorePublisherRequest;
use App\Http\Requests\UpdatePublisherRequest;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::with('books')->get();
        return response()->json([
            'status' => true,
            'data'   => PublisherResource::collection($publishers)
        ], 200);
    }

    public function store(StorePublisherRequest $request)
    {
        $publisher = Publisher::create($request->validated());
        return response()->json([
            'status'  => true,
            'message' => 'Publisher created successfully',
            'data'    => new PublisherResource($publisher)
        ], 201);
    }

    public function show($id)
    {
        $publisher = Publisher::with(['books', 'booths', 'users'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => new PublisherResource($publisher)
        ], 200);
    }

    public function update(UpdatePublisherRequest $request, $id)
    {
        $publisher = Publisher::findOrFail($id);
        $publisher->update($request->validated());
        return response()->json([
            'status'  => true,
            'message' => 'Publisher updated successfully',
            'data'    => new PublisherResource($publisher)
        ], 200);
    }

    public function destroy($id)
    {
        $publisher = Publisher::findOrFail($id);
        $publisher->books()->detach();
        $publisher->users()->detach();
        $publisher->fairEditions()->detach();
        $publisher->delete();
        return response()->json([
            'status'  => true,
            'message' => 'Publisher and all his relations deleted successfully'
        ], 200);
    }
}