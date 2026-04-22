<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // GET 
    public function index(): JsonResponse
    {
        $books = Book::latest()->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diambil',
            'data'    => $books,
        ], 200);
    }

    // GET 
    public function show(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diambil',
            'data'    => $book,
        ], 200);
    }

    // POST 
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1900',
            'stock'  => 'required|integer|min:0',
        ], [
            'title.required'  => 'Judul buku wajib diisi',
            'author.required' => 'Nama penulis wajib diisi',
            'year.required'   => 'Tahun terbit wajib diisi',
            'year.integer'    => 'Tahun terbit harus berupa angka',
            'year.min'        => 'Tahun terbit minimal 1900',
            'stock.required'  => 'Stok buku wajib diisi',
            'stock.integer'   => 'Stok buku harus berupa angka',
            'stock.min'       => 'Stok buku tidak boleh negatif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'data'    => $validator->errors(),
            ], 422);
        }

        $book = Book::create($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil ditambahkan',
            'data'    => $book,
        ], 201);
    }

    // PUT 
    public function update(Request $request, int $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year'   => 'required|integer|min:1900',
            'stock'  => 'required|integer|min:0',
        ], [
            'title.required'  => 'Judul buku wajib diisi',
            'author.required' => 'Nama penulis wajib diisi',
            'year.required'   => 'Tahun terbit wajib diisi',
            'year.integer'    => 'Tahun terbit harus berupa angka',
            'year.min'        => 'Tahun terbit minimal 1900',
            'stock.required'  => 'Stok buku wajib diisi',
            'stock.integer'   => 'Stok buku harus berupa angka',
            'stock.min'       => 'Stok buku tidak boleh negatif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'data'    => $validator->errors(),
            ], 422);
        }

        $book->update($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil diperbarui',
            'data'    => $book->fresh(),
        ], 200);
    }

    // DELETE 
    public function destroy(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
                'data'    => null,
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Buku berhasil dihapus',
            'data'    => null,
        ], 200);
    }
}