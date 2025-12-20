<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Total graduates (optionally filtered by period)
     */
    public function totalGraduates(?int $periodId = null): int
    {
        return Student::when($periodId, function ($q) use ($periodId) {
            $q->where('period_id', $periodId);
        })->count();
    }

    /**
     * Graduates count grouped by faculty
     * For bar / pie chart
     */
    public function graduatesByFaculty(?int $periodId = null)
    {
        return Student::select(
                'faculties.name as faculty',
                DB::raw('COUNT(students.id) as total')
            )
            ->join('faculties', 'faculties.id', '=', 'students.faculty_id')
            ->when($periodId, function ($q) use ($periodId) {
                $q->where('students.period_id', $periodId);
            })
            ->groupBy('faculties.name')
            ->orderBy('faculties.name')
            ->get();
    }

    /**
     * Graduates count grouped by predicate
     * (Cumlaude, Very Satisfactory, etc)
     */
    public function graduatesByPredicate(?int $periodId = null)
    {
        return Student::select(
                'graduation_predicate as predicate',
                DB::raw('COUNT(id) as total')
            )
            ->when($periodId, function ($q) use ($periodId) {
                $q->where('period_id', $periodId);
            })
            ->groupBy('graduation_predicate')
            ->orderBy('graduation_predicate')
            ->get();
    }
}
