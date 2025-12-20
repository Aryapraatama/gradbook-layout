<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'nrp',
        'name',
        'photo',
        'thesis_title',
        'gpa',
        'study_duration',
        'graduation_predicate',
        'semester',
        'period_id',
        'faculty_id',
        'department_id',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function supervisors(): BelongsToMany
    {
        return $this->belongsToMany(
            Supervisor::class,
            'student_supervisor'
        )->withPivot('order_no')
         ->orderBy('order_no');
    }
}
