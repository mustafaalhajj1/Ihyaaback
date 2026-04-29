<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\BookController;

Route::prefix('v1')->group(function () {

    Route::get('books', [BookController::class, 'index']);
    Route::get('books/{book}', [BookController::class, 'show']);

});