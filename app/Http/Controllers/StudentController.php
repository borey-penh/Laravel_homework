<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students', ['students' => $students]);
    }

    public function store(Request $request)
    {
        Student::create([
            'student_id' => 'ST001',
            'profile' => 'student1.jpg',
            'first_name' => 'Borey',
            'last_name' => 'Penh',
            'gender' => 'Male',
            'email' => 'borey@gmail.com',
            'password' => bcrypt('123456'),
            'province' => 'Phnom Penh',
            'generation_id' => 1
        ]);

        return "Student inserted successfully";
    }
}