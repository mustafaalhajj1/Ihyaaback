<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Http\Resources\PublisherResource;
use App\Http\Requests\StorePublisherRequest;
use App\Http\Requests\UpdatePublisherRequest;

class PublisherController extends Controller
{
    // عرض جميع الناشرين
    public function index()
    {
        $publishers = Publisher::with('books')->get();
        return response()->json([
            'status' => true,
            'data'   => PublisherResource::collection($publishers)
        ], 200);
    }

    // إضافة ناشر جديد
    public function store(StorePublisherRequest $request)
    {
        $publisher = Publisher::create($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Publisher created successfully',
            'data'    => new PublisherResource($publisher)
        ], 201);
    }

    // عرض بيانات ناشر معين
    public function show($id)
    {
        $publisher = Publisher::with(['books', 'booths', 'users'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => new PublisherResource($publisher)
        ], 200);
    }

    // تحديث بيانات ناشر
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

    // حذف ناشر
    public function destroy($id)
    {
        $publisher = Publisher::findOrFail($id);
        
        // فك الارتباطات قبل الحذف (حسب علاقات الـ ERD)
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