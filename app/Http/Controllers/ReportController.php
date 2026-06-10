<?php
namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index() {
        return response()->json(['status' => 'success', 'data' => Report::with(['transaction', 'borrowing'])->get()], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'trans_id' => 'required|exists:transactions,trans_id',
            'borrowing_id' => 'required|exists:borrowings,borrowing_id',
            'report_date' => 'required|date',
        ]);

        $report = Report::create($request->all());
        return response()->json(['status' => 'success', 'data' => $report], 201);
    }

    public function show($id) {
        $report = Report::with(['transaction', 'borrowing'])->find($id);
        if (!$report) return response()->json(['message' => 'Report not found'], 404);
        return response()->json(['status' => 'success', 'data' => $report], 200);
    }

    public function update(Request $request, $id) {
        $report = Report::find($id);
        if (!$report) return response()->json(['message' => 'Report not found'], 404);

        $request->validate([
            'trans_id' => 'sometimes|exists:transactions,trans_id',
            'borrowing_id' => 'sometimes|exists:borrowings,borrowing_id',
            'report_date' => 'sometimes|date',
        ]);

        $report->update($request->all());
        return response()->json(['status' => 'success', 'data' => $report], 200);
    }

    public function destroy($id) {
        $report = Report::find($id);
        if (!$report) return response()->json(['message' => 'Report not found'], 404);
        
        $report->delete();
        return response()->json(['status' => 'success', 'message' => 'Report deleted'], 200);
    }
}