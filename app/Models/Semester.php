<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property Carbon $start_date
 * @property Carbon $end_date
 */
class Semester extends Model
{
    protected $fillable = [
        'semester_code',
        'semester_name',
        'academic_year',
        'start_date',
        'end_date',
        'status',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function sections()
    {
        return $this->hasMany(CourseSection::class);
    }

    public function registrationPeriods()
    {
        return $this->hasMany(RegistrationPeriod::class);
    }

    public function displayName(): string
    {
        return $this->semester_name.' · '.$this->academic_year;
    }
}
