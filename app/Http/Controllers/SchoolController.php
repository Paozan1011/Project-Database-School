<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function index(): View
    {
        // Mengambil semua siswa beserta relasi ke enrollments dan subject
        $students = Student::with('enrollments.subject')->get();
        return view('dashboard', compact('students'));
    }
}