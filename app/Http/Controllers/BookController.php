<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request) {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%$search%')
                ->orWhere('author', 'like', '%$seach%')
                ->orWhere('publisher', 'like', '%$search%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string',
            'author'    => 'required|string',
            'publisher' => 'required|string',
            'category'  => 'required|string',
            'stock'     => 'required|integer|min:0',
            'shelf'     => 'required|string',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'success'   => true,
            'message'   => 'Buku ditambahkan!',
            'data'      => $book,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $validated = $request->validate([
            'title'     => 'required|string',
            'author'    => 'required|string',
            'publisher' => 'required|string',
            'category'  => 'required|string',
            'stock'     => 'required|integer|min:0',
            'shelf'     => 'required|string',
        ]);

        $book = Book::update($validated);

        return response()->json([
            'success'   => true,
            'message'   => 'Buku berhasil diperbaharui!',
            'data'      => $book,
        ]);
    }

    public function destroy($id) {
        Book::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus!'
        ]);
    }
}
