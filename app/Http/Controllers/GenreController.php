<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    // GET /api/genres
    public function index(): JsonResponse
    {
        return response()->json(Genre::all(), 200);
    }

    // POST /api/genres
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'required|string|unique:genres,slug',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $genre = Genre::create($validated);

        return response()->json([
            'message' => 'Genre berhasil ditambahkan',
            'data'    => $genre,
        ], 201);
    }

    // GET /api/genres/{id}
    public function show($id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        return response()->json($genre, 200);
    }

    // PUT / PATCH /api/genres/{id}
    public function update(Request $request, Genre $genre): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:100',
            'slug'        => 'sometimes|required|string|unique:genres,slug,' . $genre->id,
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $genre->update($validated);

        return response()->json([
            'message' => 'Genre berhasil diupdate',
            'data'    => $genre,
        ], 200);
    }

    // DELETE /api/genres/{id}
    public function destroy(Genre $genre): JsonResponse
    {
        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan'], 404);
        }

        $genre->delete();

        return response()->json(['message' => 'Genre berhasil dihapus'], 200);
    }
}
