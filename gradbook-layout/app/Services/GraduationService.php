<?php

namespace App\Services;

use App\Models\Period;
use App\Models\Student;
use Illuminate\Http\Request;

class GraduationService
{
    /**
     * Get all available periods (for dropdown / filter)
     */
    public function getPeriods()
    {
        return Period::orderByDesc('year')->get();
    }

    /**
     * Core method
     * Used by:
     * - Admin GraduationController
     * - Public GraduationController
     * - PdfController
     */
    public function getGraduates(Request $request)
    {
        $query = Student::with([
            'period',
            'faculty',
            'department',
            'supervisors'
        ]);

        // Filter by period
        if ($request->filled('period_id')) {
            $query->where('period_id', $request->period_id);
        }

        // Optional filter by faculty
        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }

        // Optional filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        return $query
            ->join('departments', 'students.department_id', '=', 'departments.id')
            ->orderBy('students.faculty_id')
            ->orderByRaw("
                FIELD(
                    departments.degree,
                    'S3',
                    'S2',
                    'S1',
                    'Applied'
                )
            ")
            ->select('students.*')
            ->get()
            ->groupBy(fn ($item) => $item->faculty->name);
    }
}
