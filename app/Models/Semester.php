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

    public function shortName(): string
    {
        $name = trim($this->semester_name);

        return preg_replace('/\s*[·\/]?\s*(?:Năm học\s*)?\d{4}\s*[-–—]\s*\d{4}$/iu', '', $name) ?: $name;
    }

    public function displayName(): string
    {
        $year = str_replace(['-', '—'], '–', trim($this->academic_year));

        return $this->shortName().' · '.$year;
    }
}
