<?php

namespace App\Http\Controllers\API;

use App\Models\Book;
use App\Http\Controllers\Controller;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['authors','publisher','category'])->get();

        return response()->json([
            'status' => true,
            'data' => $books
        ]);
    }

    public function show(Book $book)
    {
    $book->load(['authors','publisher','category']);

    return response()->json([
        'status' => true,
        'data' => $book
    ]);
}
}