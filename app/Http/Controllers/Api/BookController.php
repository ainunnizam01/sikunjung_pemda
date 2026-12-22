<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::query()->latest()->get();

        return response()->json([
            'message' => 'Daftar buku berhasil diambil.',
            'data' => $books,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'external_id' => ['nullable', 'string', 'max:255', 'unique:books,external_id'],
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'first_publish_year' => ['nullable', 'integer'],
            'synced_at' => ['nullable', 'date'],
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Buku berhasil ditambahkan.',
            'data' => $book,
        ], 201);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'message' => 'Detail buku berhasil diambil.',
            'data' => $book,
        ], 200);
    }

    public function update(Request $request, Book $book): JsonResponse
    {
        $validated = $request->validate([
            'external_id' => ['nullable', 'string', 'max:255', 'unique:books,external_id,' . $book->id],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'first_publish_year' => ['nullable', 'integer'],
            'synced_at' => ['nullable', 'date'],
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Buku berhasil diperbarui.',
            'data' => $book,
        ], 200);
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus.',
        ], 200);
    }
}