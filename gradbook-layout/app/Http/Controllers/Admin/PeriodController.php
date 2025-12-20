<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        return view('admin.periods.index', [
            'periods' => Period::orderByDesc('year')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'year' => 'required|integer',
        ]);

        Period::create($request->all());

        return back()->with('success', 'Period created');
    }

    public function update(Request $request, Period $period)
    {
        $period->update($request->all());
        return back()->with('success', 'Period updated');
    }

    public function destroy(Period $period)
    {
        $period->delete();
        return back()->with('success', 'Period deleted');
    }
}
