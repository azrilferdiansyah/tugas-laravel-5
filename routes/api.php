<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\BookController;

// Authors
Route::apiResource('authors', AuthorController::class);

// Genres
Route::apiResource('genres', GenreController::class);

// Books
Route::apiResource('books', BookController::class);
