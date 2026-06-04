<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Generation;

class GenerationController extends Controller
{
    public function index()
    {
        $generations = Generation::all();
        return view('generations', compact('generations'));
    }
}
