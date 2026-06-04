<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;

abstract class Controller
{
    public function index()
    {
        $students = Student::all();

        return view('students.index', compact('students'));
    }
}
