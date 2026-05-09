<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    // عرض كل الفئات
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'status' => true,
            'data'   => CategoryResource::collection($categories)
        ], 200);
    }

    // إضافة فئة جديدة
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Category created successfully',
            'data'    => new CategoryResource($category)
        ], 201);
    }

    // عرض فئة واحدة مع كتبها
    public function show($id)
    {
        $category = Category::with('books')->findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => new CategoryResource($category)
        ], 200);
    }

    // تحديث فئة
    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Category updated successfully',
            'data'    => new CategoryResource($category)
        ], 200);
    }

    // حذف فئة
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // فك الارتباط بالكتب في الجدول الوسيط قبل الحذف
        $category->books()->detach();
        
        $category->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Category deleted successfully'
        ], 200);
    }
}