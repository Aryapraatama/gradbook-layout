<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    protected $fillable = [
        'name',
        'year',
        'is_active',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
