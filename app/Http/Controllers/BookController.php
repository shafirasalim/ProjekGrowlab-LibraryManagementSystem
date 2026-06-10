<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => Book::all()], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'bk_title' => 'required|string|max:255',
            'bk_name' => 'required|string|max:255',
            'publisher' => 'required|string',
            'author' => 'required|string',
            'bk_num' => 'required|integer',
            'pub_date' => 'required|date',
        ]);

        $book = Book::create($request->all());
        return response()->json(['status' => 'success', 'data' => $book], 201);
    }

    public function show($id) {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);
        return response()->json(['status' => 'success', 'data' => $book], 200);
    }

    public function update(Request $request, $id) {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);

        $request->validate([
            'bk_title' => 'sometimes|string|max:255',
            'bk_name' => 'sometimes|string|max:255',
            'publisher' => 'sometimes|string',
            'author' => 'sometimes|string',
            'bk_num' => 'sometimes|integer',
            'pub_date' => 'sometimes|date',
        ]);

        $book->update($request->all());
        return response()->json(['status' => 'success', 'data' => $book], 200);
    }

    public function destroy($id) {
        $book = Book::find($id);
        if (!$book) return response()->json(['message' => 'Book not found'], 404);
        
        $book->delete();
        return response()->json(['status' => 'success', 'message' => 'Book deleted'], 200);
    }
}