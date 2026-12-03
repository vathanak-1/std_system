<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index()
    {
        return Teacher::all();
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'teacher_code'=> 'required|string|unique:teachers,teacher_code',
            'first_name'=> 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hire_date' => 'required|date',
            'email' => 'required|email|unique:teachers,email',
        ]);

    $teacher = Teacher::create($validated);

    return response()->json([
        'message' => 'Teacher created successfully',
        'teacher' => $teacher,
    ], 201);
    }

    public function show($id)
    {
        $teacher = Teacher::find($id);

        if($teacher == null) {
            return response()->json([
                'message' => 'Teacher not found'
            ], 404);
        }

        return response()->json($teacher);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::find($id);

        if($teacher == null) {
            return response()->json([
                'message' => 'Teacher not found'
            ], 404);
        }

        $validated = $request->validate([
        'first_name' => 'sometimes|string|max:255',
        'last_name' => 'sometimes|string|max:255',
        'gender' => 'sometimes|in:Male,Female',
        'date_of_birth' => 'sometimes|date',
        'phone' => 'sometimes|nullable|string|max:20',
        'address' => 'sometimes|nullable|string',
        'hire_date' => 'sometimes|date',

        'teacher_code' =>  [
            'sometimes',
            'string',
            Rule::unique('teachers', 'teacher_code')->ignore($teacher->id),
        ],

        'email' => [
        'sometimes',
        'email',
        Rule::unique('teachers', 'email')->ignore($teacher->id),
        ],
        
        ]);

        $teacher->update($validated);

        return response()->json([
            'message' => 'Teacher updated successfully',
            'teacher' =>$teacher
        ]);
    }

    public function destroy($id)
    {
        $teacher = Teacher::find($id);

        if ($teacher==null) {
            return response()->json([
                'message' => 'Teacher not found'
            ], 404);
        }

        $teacher->delete();

        return response()->json([
            'message' =>'Teacher deleted successfully',
            'teacher' =>$teacher
        ],200);
    }
}