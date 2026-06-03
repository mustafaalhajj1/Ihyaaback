<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    // عرض الكل
    public function index()
    {
        return response()->json(Author::with('books')->get(), 200);
    }

    // إضافة مؤلف جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'nationality' => 'nullable|string',
            'bio'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'death_date'  => 'nullable|date',
            'gender'      => 'nullable|in:male,female',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('authors', 'public');
        }

        // قيم افتراضية للحقول الإجبارية في قاعدة البيانات
        $validated['gender']      = $validated['gender']      ?? 'male';
        $validated['nationality'] = $validated['nationality'] ?? '';
        $validated['bio']         = $validated['bio']         ?? '';
        $validated['birth_date']  = $validated['birth_date']  ?? '1900-01-01';
        $validated['death_date']  = $validated['death_date']  ?? null;

        // إذا كان المؤلف موجوداً مسبقاً أرجع بياناته بدل إنشاء مكرر
        $existing = Author::where('name', $validated['name'])->first();
        if ($existing) {
            return response()->json($existing, 200);
        }

        $author = Author::create($validated);
        return response()->json($author, 201);
    }

    // عرض مؤلف واحد
    public function show(Author $author)
    {
        return response()->json($author->load('books', 'events'), 200);
    }

    // تعديل بيانات مؤلف
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'gender' => 'in:male,female',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('authors', 'public');
        }

        $author->update($validated);
        return response()->json($author, 200);
    }

    // حذف مؤلف (للأدمن فقط حسب الـ Routes)
    public function destroy(Author $author)
    {
        $author->delete();
        return response()->json(['message' => 'Author deleted successfully'], 200);
    }
}