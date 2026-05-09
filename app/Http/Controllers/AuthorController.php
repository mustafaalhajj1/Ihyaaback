<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Http\Resources\AuthorResource;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return response()->json([
            'status' => true,
            'data'   => AuthorResource::collection($authors)
        ]);
    }

    public function store(StoreAuthorRequest $request)
    {
        $author = Author::create($request->validated());
        return response()->json([
            'status' => true,
            'message' => 'Author created successfully',
            'data' => new AuthorResource($author)
        ], 201);
    }

    public function show($id)
    {
        $author = Author::with(['books', 'events'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data' => new AuthorResource($author)
        ]);
    }

    public function update(UpdateAuthorRequest $request, $id)
    {
        $author = Author::findOrFail($id);
        $author->update($request->validated());
        
        return response()->json([
            'status' => true,
            'message' => 'Author updated successfully',
            'data' => new AuthorResource($author)
        ]);
    }

    public function destroy($id)
    {
        $author = Author::findOrFail($id);
        
        // فك الارتباط بالكتب والفعاليات في الجداول الوسيطة أولاً
        $author->books()->detach();
        $author->events()->detach();
        
        $author->delete();

        return response()->json([
            'status' => true,
            'message' => 'Author deleted successfully'
        ]);
    }
}