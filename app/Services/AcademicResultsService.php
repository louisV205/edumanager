<?php

namespace App\Services;

use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Support\Collection;

class AcademicResultsService
{
    public function forStudent(Student $student, ?Semester $semester): array
    {
        $history = $student->sections()->wherePivot('status', Enrollment::REGISTERED)
            ->join('semesters', 'semesters.id', '=', 'course_sections.semester_id')
            ->when($semester, function ($query) use ($semester): void {
                $startDate = $semester->start_date->toDateString();
                $query->where(function ($scope) use ($semester, $startDate): void {
                    $scope->whereDate('semesters.start_date', '<', $startDate)
                        ->orWhere(function ($sameDate) use ($semester, $startDate): void {
                            $sameDate->whereDate('semesters.start_date', '=', $startDate)
                                ->where('semesters.id', '<=', $semester->id);
                        });
                });
            })
            ->orderByRaw('DATE(semesters.start_date) DESC')
            ->orderByDesc('semesters.id')
            ->orderBy('course_sections.section_code')
            ->with('course')->get(['course_sections.*']);

        $published = $history->where('grade_status', CourseSection::GRADES_PUBLISHED);
        $grades = $student->grades()->complete()->whereNotNull('gpa_score')
            ->whereIn('section_id', $published->modelKeys())->get()->toBase()->keyBy('section_id');

        $registered = $history->where('semester_id', $semester?->id)->values();
        $termGrades = $grades->only($registered->modelKeys());

        // Keep the best passing attempt per course, or the most recent failure if none passed.
        $attempts = [];
        foreach ($history as $section) {
            $grade = $grades->get($section->id);
            if (! $grade) {
                continue;
            }

            $previous = $attempts[$section->course_id] ?? null;
            if (! $previous || ($grade->passed() && (! $previous->passed() || $grade->final_score > $previous->final_score))) {
                $attempts[$section->course_id] = $grade;
            }
        }

        return [
            'registered' => $registered,
            'grades' => $termGrades,
            'term' => $this->summary($registered, $termGrades),
            'cumulative' => $this->summary($history, collect($attempts)->keyBy('section_id')),
        ];
    }

    private function summary(Collection $sections, Collection $grades): array
    {
        $credits = $sections->pluck('course.credits', 'id');
        $published = $passed = $points10 = $points4 = 0;
        foreach ($grades as $grade) {
            $weight = (int) $credits->get($grade->section_id, 0);
            $isPassed = $grade->passed();
            $published += $weight;
            $passed += $isPassed ? $weight : 0;
            $points10 += $weight * $grade->final_score;
            $points4 += $weight * ($isPassed ? $grade->gpa_score : 0);
        }

        $average4 = $published ? round($points4 / $published, 2) : null;

        return [
            'registered' => $credits->sum(),
            'published' => $published,
            'passed' => $passed,
            'debt' => $published - $passed,
            'average10' => $published ? round($points10 / $published, 2) : null,
            'average4' => $average4,
            'classification' => match (true) {
                $average4 === null => null,
                $average4 >= 3.6 => 'Xuất sắc',
                $average4 >= 3.2 => 'Giỏi',
                $average4 >= 2.5 => 'Khá',
                $average4 >= 2 => 'Trung bình',
                $average4 >= 1 => 'Yếu',
                default => 'Kém',
            },
        ];
    }
}
