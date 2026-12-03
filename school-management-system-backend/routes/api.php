<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SchoolClassController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/teachers', [TeacherController::class, 'index']);

Route::get('/teachers/{id}', [TeacherController::class, 'show']);

Route::post('/teachers', [TeacherController::class, 'store']);

Route::patch('/teacher/{id}', [TeacherController::class, 'update']);

Route::delete('/teacher/{id}', [TeacherController::class, 'destroy']);

Route::get('/students', [StudentController::class, 'index']);

Route::post('/students', [StudentController::class, 'store']);

Route::get('/students/{id}', [StudentController::class, 'show']);

Route::patch('/students/{id}', [StudentController::class, 'update']);

Route::delete('/students/{id}', [StudentController::class, 'destroy']);

Route::post('/classes', [SchoolClassController::class, 'store']);

Route::get('/classes', [SchoolClassController::class, 'index']);

