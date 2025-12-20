<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['faculty','department','period'])
            ->paginate(15);

        return view('admin.students.index', compact('students'));
    }

    public function store(Request $request)
    {
        Student::create($request->all());

        return redirect()->back()
            ->with('success', 'Student added successfully');
    }
}
