<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\CourseSection;
use App\Models\Semester;
use App\Services\AcademicResultsService;
use App\Services\CsvDownload;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KetQuaHocTapController extends Controller
{
    public function index(Request $request, AcademicResultsService $results): View|StreamedResponse
    {
        $student = $request->user()->student;

        $semesters = Semester::orderByDesc('start_date')->orderByDesc('id')->get();
        $semester = $semesters->firstWhere('id', $request->integer('semester_id'))
            ?? $semesters->firstWhere('is_active', true)
            ?? $semesters->first();

        ['registered' => $registered, 'grades' => $grades, 'term' => $term, 'cumulative' => $cumulative] = $results->forStudent($student, $semester);
        $registered->load('lecturer');

        $query = $request->string('q')->trim()->limit(100, '')->toString();
        $sections = $query === '' ? $registered : $registered->filter(fn (CourseSection $section) => mb_stripos($section->section_code, $query) !== false
            || mb_stripos($section->course?->course_code ?? '', $query) !== false
            || mb_stripos($section->course?->course_name ?? '', $query) !== false);

        $publishedSections = $sections->whereIn('id', $grades->keys());
        if ($request->query('export') === 'csv') {
            return CsvDownload::make('bang-diem.csv', [
                'Mã lớp', 'Môn học', 'Tín chỉ', 'Chuyên cần', 'Giữa kỳ', 'Cuối kỳ',
                'Tổng kết', 'Thang điểm 4', 'Điểm chữ', 'Kết quả',
            ], $publishedSections->map(function (CourseSection $section) use ($grades) {
                $grade = $grades->get($section->id);

                return [
                    $section->section_code, $section->course?->course_name, $section->course?->credits,
                    $grade->attendance_score, $grade->midterm_score, $grade->final_exam_score, $grade->final_score,
                    $grade->gpa_score, $grade->letter_grade, $grade->passed() ? 'Đạt' : 'Không đạt',
                ];
            }));
        }

        $passedCredits = $term['passed'];

        return view('sinhvien.ket-qua', compact(
            'student', 'semesters', 'semester', 'registered', 'sections', 'grades', 'query',
            'term', 'cumulative', 'passedCredits', 'publishedSections'
        ));
    }
}
