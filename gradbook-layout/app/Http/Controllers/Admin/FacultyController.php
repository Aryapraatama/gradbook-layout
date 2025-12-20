<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        return view('admin.faculties.index', [
            'faculties' => Faculty::orderBy('order_no')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Faculty::create($request->all());
        return back()->with('success', 'Faculty created');
    }

    public function update(Request $request, Faculty $faculty)
    {
        $faculty->update($request->all());
        return back()->with('success', 'Faculty updated');
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();
        return back()->with('success', 'Faculty deleted');
    }
}
