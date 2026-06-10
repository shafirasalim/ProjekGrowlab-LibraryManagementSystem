<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => Transaction::with(['student', 'borrowing'])->get()], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'trans_name' => 'required|string|max:255',
            'borrowing_id' => 'required|exists:borrowings,borrowing_id',
            'stud_id' => 'required|exists:students,stud_id',
            'trans_date' => 'required|date',
        ]);

        $transaction = Transaction::create($request->all());
        return response()->json(['status' => 'success', 'data' => $transaction], 201);
    }

    public function show($id) {
        $transaction = Transaction::with(['student', 'borrowing'])->find($id);
        if (!$transaction) return response()->json(['message' => 'Transaction not found'], 404);
        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }

    public function update(Request $request, $id) {
        $transaction = Transaction::find($id);
        if (!$transaction) return response()->json(['message' => 'Transaction not found'], 404);

        $request->validate([
            'trans_name' => 'sometimes|string|max:255',
            'borrowing_id' => 'sometimes|exists:borrowings,borrowing_id',
            'stud_id' => 'sometimes|exists:students,stud_id',
            'trans_date' => 'sometimes|date',
        ]);

        $transaction->update($request->all());
        return response()->json(['status' => 'success', 'data' => $transaction], 200);
    }

    public function destroy($id) {
        $transaction = Transaction::find($id);
        if (!$transaction) return response()->json(['message' => 'Transaction not found'], 404);
        
        $transaction->delete();
        return response()->json(['status' => 'success', 'message' => 'Transaction deleted'], 200);
    }
}