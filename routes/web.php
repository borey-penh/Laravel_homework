<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\GenerationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index']);
Route::get('/student-insert', [StudentController::class, 'store']);

Route::get('/teachers', [TeacherController::class, 'index']);
Route::get('/teacher-insert', [StudentController::class, 'teacherInsert']);
Route::get('/subjects', [SubjectController::class, 'index']);
Route::get('/classes', [ClassController::class, 'index']);
Route::get('/terms', [TermController::class, 'index']);
Route::get('/generations', [GenerationController::class, 'index']);
