<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'is_locked' => 'boolean',
    ];

    public static function isPassing(float $total, float $exam): bool
    {
        return $total >= 4 && $exam >= 4;
    }

    /** @return array{float|int, string} */
    public static function conversion(float $total, float $exam): array
    {
        return match (true) {
            ! self::isPassing($total, $exam) => [0, 'F'],
            $total >= 8.5 => [4, 'A'],
            $total >= 8 => [3.5, 'B+'],
            $total >= 7 => [3, 'B'],
            $total >= 6.5 => [2.5, 'C+'],
            $total >= 5.5 => [2, 'C'],
            $total >= 5 => [1.5, 'D+'],
            default => [1, 'D'],
        };
    }

    protected function letterGrade(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->final_score === null || $this->final_exam_score === null
            ? null : self::conversion($this->final_score, $this->final_exam_score)[1]);
    }

    protected function gpaScore(): Attribute
    {
        return Attribute::get(fn (): ?float => $this->final_score === null || $this->final_exam_score === null
            ? null : self::conversion($this->final_score, $this->final_exam_score)[0]);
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
