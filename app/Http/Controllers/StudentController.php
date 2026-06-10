<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // 1. READ ALL
    public function index() {
        return response()->json(['status' => 'success', 'data' => Student::all()], 200);
    }

    // 2. CREATE
    public function store(Request $request) {
        $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'age' => 'nullable|integer',
            'contact_id' => 'nullable|string', // Diperbaiki dari contract_id
            'stud_email' => 'required|email|unique:students,stud_email',
            'stud_pass' => 'required|string|min:6',
        ]);

        $data = $request->all();
        // Hash password sebelum disimpan ke database
        $data['stud_pass'] = Hash::make($data['stud_pass']);

        $student = Student::create($data);
        return response()->json(['status' => 'success', 'data' => $student], 201);
    }

    // 3. READ SINGLE
    public function show($id) {
        $student = Student::find($id);
        if (!$student) return response()->json(['message' => 'Student not found'], 404);
        
        return response()->json(['status' => 'success', 'data' => $student], 200);
    }

    // 4. UPDATE
    public function update(Request $request, $id) {
        $student = Student::find($id);
        if (!$student) return response()->json(['message' => 'Student not found'], 404);

        $request->validate([
            'fname' => 'sometimes|string|max:255',
            'lname' => 'sometimes|string|max:255',
            'gender' => 'sometimes|in:Male,Female',
            'age' => 'nullable|integer',
            'contact_id' => 'nullable|string',
            'stud_email' => 'sometimes|email|unique:students,stud_email,' . $student->stud_id . ',stud_id',
            'stud_pass' => 'nullable|string|min:6',
        ]);

        $data = $request->all();
        
        // Hash password hanya jika user menginput password baru
        if ($request->has('stud_pass')) {
            $data['stud_pass'] = Hash::make($data['stud_pass']);
        } else {
            unset($data['stud_pass']); // Hapus password dari array update jika tidak diganti
        }

        $student->update($data);
        return response()->json(['status' => 'success', 'data' => $student], 200);
    }

    // 5. DELETE
    public function destroy($id) {
        $student = Student::find($id);
        if (!$student) return response()->json(['message' => 'Student not found'], 404);
        
        $student->delete();
        return response()->json(['status' => 'success', 'message' => 'Student deleted'], 200);
    }
}