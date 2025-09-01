<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showDashboard(): View
    {
        $students = User::where('role', 'alumno')->get();
        return view('admin.dashboard', compact('students'));
    }

    public function verAlumnos(): View
    {
        $alumnos = User::where('role', 'alumno')->get();
        return view('admin.alumnos', compact('alumnos'));
    }
}