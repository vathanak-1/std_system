<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;

class SchoolClassController extends Controller
{

    public function index()
    {
        return SchoolClass::all();
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_name' => 'required|string',
            'teacher_id' => 'required|integer|exists:teachers,id',
            'academic_year' => 'required|string',
        ]);

        $schoolClass = SchoolClass::create($validated);

        return response()->json([
            'message' => 'Class created successfully',
            'class' => $schoolClass,
        ],201);
    }
}