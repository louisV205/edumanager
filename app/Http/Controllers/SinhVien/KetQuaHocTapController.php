<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KetQuaHocTapController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;

        $semesters = Semester::orderByDesc('start_date')->get();
        $semester = $semesters->firstWhere('id', $request->integer('semester_id'))
            ?? $semesters->firstWhere('is_active', true)
            ?? $semesters->first();

        $registered = $student->sections()->wherePivot('status', Enrollment::REGISTERED)
            ->where('course_sections.semester_id', $semester?->id)
            ->with(['course', 'lecturer'])->orderBy('section_code')->get();

        $grades = $student->grades()->complete()
            ->whereHas('section', fn ($section) => $section->where('semester_id', $semester?->id)
                ->where('grade_status', CourseSection::GRADES_PUBLISHED))
            ->whereIn('section_id', $student->enrollments()->registered()->select('section_id'))
            ->get()->keyBy('section_id');

        $query = $request->string('q')->trim()->limit(100, '')->toString();
        $sections = $query === '' ? $registered : $registered->filter(fn (CourseSection $section) =>
            mb_stripos($section->section_code, $query) !== false
            || mb_stripos($section->course?->course_code ?? '', $query) !== false
            || mb_stripos($section->course?->course_name ?? '', $query) !== false);

        $creditTotal = $registered->sum(fn (CourseSection $section) => $section->course?->credits ?? 0);
        $publishedCredits = $registered->whereIn('id', $grades->keys())
            ->sum(fn (CourseSection $section) => $section->course?->credits ?? 0);
        $passedIds = $grades->filter(fn ($grade) => $grade->final_score >= 4)->keys();
        $passedCredits = $registered->whereIn('id', $passedIds)->sum(fn (CourseSection $section) => $section->course?->credits ?? 0);

        return view('sinhvien.ket-qua', compact(
            'student', 'semesters', 'semester', 'registered', 'sections', 'grades', 'query',
            'creditTotal', 'publishedCredits', 'passedCredits'
        ));
    }
}
