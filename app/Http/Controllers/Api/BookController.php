<?php

namespace App\Http\Controllers\Api;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $data = Book::all();

        return response()->json([
            "status" => true,
            "message" => "Data berhasil diambil",
            "data" => $data
        ]);
    }

    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ]);
        }

        return response()->json([
            "status" => true,
            "message" => "Data ditemukan",
            "data" => $book
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "title" => "required",
            "author" => "required",
            "year" => "required|integer|min:1900",
            "stock" => "required|integer|min:0"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors(),
                "data" => null
            ]);
        }

        $book = Book::create($request->all());

        return response()->json([
            "status" => true,
            "message" => "Data berhasil ditambahkan",
            "data" => $book
        ]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ]);
        }

        $validator = Validator::make($request->all(), [
            "title" => "required",
            "author" => "required",
            "year" => "required|integer|min:1900",
            "stock" => "required|integer|min:0"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => false,
                "message" => $validator->errors(),
                "data" => null
            ]);
        }

        $book->update($request->all());

        return response()->json([
            "status" => true,
            "message" => "Data berhasil diupdate",
            "data" => $book
        ]);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ]);
        }

        $book->delete();

        return response()->json([
            "status" => true,
            "message" => "Data berhasil dihapus",
            "data" => null
        ]);
    }
}
