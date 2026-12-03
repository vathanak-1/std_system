<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        return Student::with('schoolClass')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_code' => 'required|string|unique:students,student_code',
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:20',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'class_id' => 'required|integer|exists:classes,id',
            'enrollment_date' => 'required|date',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student,
        ],201);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message'=>'Student not found'
            ],404);
        }
        return response()->json($student,200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if(!$student){
            return response()->json([
                'message' => 'Student not found'
            ],404);
        }

        $validated = $request->validate([
            'student_code' => 'required|string|unique:students,student_code,' .$id,
            'first_name' => 'required|string|max:20',
            'last_name' => 'required|string|max:20',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'class_id' => 'required|integer|exists:classes,id',
            'enrollment_date' => 'required|date',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student update successfully',
            'student' => $student
        ],200);
    }

    public function destroy($id){

        $student = Student::find($id);

        if($student==null) {
            return response()->json([
                'message' =>'Student not found'
        ],404);
        }
        $student->delete();

        return response()->json([
            'message'=> 'Student deleted successfully',
            'student' => $student
        ],200);
        
    }
}
