<?php

namespace App\Http\Controllers\Api;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookController extends Controller
{
    // GET /api/books
    public function index()
    {
        return response()->json(Book::all());
    }

    // POST /api/books
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun' => 'required|digits:4'
        ]);

        $book = Book::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    // GET /api/books/{id}
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return response()->json($book);
    }

    // PUT /api/books/{id}
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $book
        ]);
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        Book::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
