<?php
namespace App\Http\Controllers;

use App\Models\BookStatus;
use Illuminate\Http\Request;

class BookStatusController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => BookStatus::all()], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'book_id' => 'required|exists:books,book_id',
            'status_name' => 'required|string|max:255',
        ]);

        $status = BookStatus::create($request->all());
        return response()->json(['status' => 'success', 'data' => $status], 201);
    }

    public function show($id) {
        $status = BookStatus::find($id);
        if (!$status) return response()->json(['message' => 'Status not found'], 404);
        return response()->json(['status' => 'success', 'data' => $status], 200);
    }

    public function update(Request $request, $id) {
        $status = BookStatus::find($id);
        if (!$status) return response()->json(['message' => 'Status not found'], 404);

        $request->validate([
            'book_id' => 'sometimes|exists:books,book_id',
            'status_name' => 'sometimes|string|max:255',
        ]);

        $status->update($request->all());
        return response()->json(['status' => 'success', 'data' => $status], 200);
    }

    public function destroy($id) {
        $status = BookStatus::find($id);
        if (!$status) return response()->json(['message' => 'Status not found'], 404);
        
        $status->delete();
        return response()->json(['status' => 'success', 'message' => 'Status deleted'], 200);
    }
}