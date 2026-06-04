<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers', compact('teachers'));
    }

    public function teacherInsert()
    {
        Teacher::create([
            'first_name' => 'John',
            'last_name' => 'Smith',
            'email' => 'john@gmail.com',
            'phone' => '012345678',
            'profile' => 'john.jpg',
            'password' => bcrypt('123456')
        ]);

        return "Teacher inserted";
    }
}
