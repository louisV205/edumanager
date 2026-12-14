<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'section_id',
        'attendance_score',
        'midterm_score',
        'final_exam_score',
        'final_score',
        'gpa_score',
        'letter_grade',
        'status',
        'is_locked',
        'entered_by_lecturer_id',
    ];

    protected $casts = [
        'attendance_score' => 'float',
        'midterm_score' => 'float',
        'final_exam_score' => 'float',
        'final_score' => 'float',
        'gpa_score' => 'float',
        'is_locked' => 'boolean',
    ];

    public static function isPassing(float $total, float $exam): bool
    {
        return $total >= 4 && $exam >= 4;
    }

    public function passed(): bool
    {
        return self::isPassing((float) $this->final_score, (float) $this->final_exam_score);
    }

    public function scopeComplete(Builder $query): Builder
    {
        return $query->whereNotNull('attendance_score')->whereNotNull('midterm_score')
            ->whereNotNull('final_exam_score')->whereNotNull('final_score');
    }

    public static function completedCounts(Collection $sectionIds): Collection
    {
        return self::complete()
            ->join('enrollments', function ($join) {
                $join->on('enrollments.section_id', '=', 'grades.section_id')
                    ->on('enrollments.student_id', '=', 'grades.student_id');
            })
            ->whereIn('grades.section_id', $sectionIds)
            ->where('enrollments.status', Enrollment::REGISTERED)
            ->selectRaw('grades.section_id, COUNT(*) as total')
            ->groupBy('grades.section_id')
            ->pluck('total', 'section_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class, 'entered_by_lecturer_id');
    }
}
