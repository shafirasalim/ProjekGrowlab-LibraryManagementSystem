<?php
namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => Borrowing::with(['student', 'book'])->get()], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'book_id' => 'required|exists:books,book_id',
            'stud_id' => 'required|exists:students,stud_id',
            'date_borrowed' => 'required|date',
            'date_return' => 'nullable|date',
        ]);

        $borrowing = Borrowing::create($request->all());
        return response()->json(['status' => 'success', 'data' => $borrowing], 201);
    }

    public function show($id) {
        $borrowing = Borrowing::with(['student', 'book'])->find($id);
        if (!$borrowing) return response()->json(['message' => 'Borrowing not found'], 404);
        return response()->json(['status' => 'success', 'data' => $borrowing], 200);
    }

    public function update(Request $request, $id) {
        $borrowing = Borrowing::find($id);
        if (!$borrowing) return response()->json(['message' => 'Borrowing not found'], 404);

        $request->validate([
            'book_id' => 'sometimes|exists:books,book_id',
            'stud_id' => 'sometimes|exists:students,stud_id',
            'date_borrowed' => 'sometimes|date',
            'date_return' => 'nullable|date',
        ]);

        $borrowing->update($request->all());
        return response()->json(['status' => 'success', 'data' => $borrowing], 200);
    }

    public function destroy($id) {
        $borrowing = Borrowing::find($id);
        if (!$borrowing) return response()->json(['message' => 'Borrowing not found'], 404);
        
        $borrowing->delete();
        return response()->json(['status' => 'success', 'message' => 'Borrowing deleted'], 200);
    }
}