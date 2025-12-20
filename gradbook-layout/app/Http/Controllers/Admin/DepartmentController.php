<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('admin.departments.index', [
            'departments' => Department::with('faculty')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required',
            'name'       => 'required',
            'degree'     => 'required'
        ]);

        Department::create($request->all());
        return back()->with('success', 'Department created');
    }

    public function update(Request $request, Department $department)
    {
        $department->update($request->all());
        return back()->with('success', 'Department updated');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted');
    }
}
