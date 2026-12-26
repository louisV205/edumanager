<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lecturer;
use App\Models\Semester;
use App\Services\LichHocService;
use App\Services\XepLichService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NguyenVongController extends Controller
{
    public function index(Request $request, LichHocService $service): View
    {
        $terms = $service->terms($request);
        $semester = $terms['semester'];
        $dated = $service::available();
        $wishes = $classes = collect();
        $rate = null;
        if ($dated && $semester) {
            $wishes = DB::table('study_requests as r')->join('students as s', 's.id', '=', 'r.student_id')
                ->join('courses as c', 'c.id', '=', 'r.course_id')
                ->join('grades as g', 'g.id', '=', 'r.previous_grade_id')
                ->leftJoin('course_sections as assigned', 'assigned.id', '=', 'r.section_id')
                ->where('r.semester_id', $semester->id)->orderByRaw("r.status='pending' DESC")->orderBy('c.course_code')->orderBy('r.id')
                ->get(['r.*', 's.student_code', 's.fullname', 'g.final_score', 'c.course_name', 'c.course_code', 'assigned.section_code']);
            $classes = CourseSection::with(['course', 'schedules', 'lecturer'])->withCount([
                'enrollments as occupied' => fn ($q) => $q->registered(),
            ])->where('semester_id', $semester->id)->where('section_type', 'requested')->orderBy('section_code')->get();
            $rate = DB::table('tuition_rates')->where('academic_year', str_replace(['–', '—', ' '], ['-', '-', ''], $semester->academic_year))->value('price_per_credit');
        }

        return view('admin.nguyen-vong', $terms + compact('wishes', 'classes', 'dated', 'rate') + [
            'catalog' => 'lop-nguyen-vong',
            'lecturers' => Lecturer::orderBy('fullname')->get(),
            'courses' => Course::where('status', 'Đang sử dụng')->orderBy('course_name')->get(),
        ]);
    }

    public function store(Request $request, XepLichService $service): RedirectResponse
    {
        $data = $request->validate(XepLichService::PLAN_RULES + [
            'section_code' => 'required|string|max:60|unique:course_sections,section_code',
            'semester_id' => 'required|integer|exists:semesters,id',
            'course_id' => 'required|integer|exists:courses,id',
            'capacity' => 'required|integer|min:1|max:10000',
        ], XepLichService::MESSAGES + [
            'course_id.*' => 'Hãy chọn môn học trong danh sách.',
            'semester_id.*' => 'Hãy chọn học kỳ trong danh sách.',
            'capacity.*' => 'Sĩ số tối đa phải là số nguyên từ 1 đến 10.000.',
            'section_code.unique' => 'Mã lớp đã tồn tại. Hãy chọn mã khác.',
            'section_code.*' => 'Hãy nhập mã lớp, tối đa 60 ký tự.',
        ]);
        LichHocService::save(fn () => DB::transaction(function () use ($data, $request, $service) {
            $term = Semester::lockForUpdate()->findOrFail($data['semester_id']);
            if ($term->end_date->toDateString() < now('Asia/Ho_Chi_Minh')->toDateString()
                || ! Course::whereKey($data['course_id'])->where('status', 'Đang sử dụng')->exists()) {
                throw ValidationException::withMessages(['course_id' => 'Học kỳ đã kết thúc hoặc môn học ngừng sử dụng.']);
            }
            $section = new CourseSection;
            $section->fill($data);
            $section->section_type = 'requested';
            $section->status = 'Đang mở';
            $section->save();
            $service->generate($section, $data, $request->user()->id);
        }));

        return to_route('admin.nguyenvong', ['semester_id' => $data['semester_id']])
            ->with('success', 'Đã mở lớp '.$data['section_code'].' và xếp lịch. Hãy chọn lớp cho các nguyện vọng phù hợp.');
    }

    public function review(Request $request, int $wish): RedirectResponse
    {
        $data = $request->validate(['decision' => 'required|in:opened,rejected', 'section_id' => 'nullable|required_if:decision,opened|integer']);
        LichHocService::save(fn () => DB::transaction(function () use ($request, $data, $wish) {
            $row = DB::table('study_requests')->where('id', $wish)->lockForUpdate()->first();
            abort_unless($row, 404);
            if ($row->status !== 'pending') {
                throw ValidationException::withMessages(['wish' => 'Nguyện vọng đã được xử lý.']);
            }
            $section = null;
            if ($data['decision'] === 'opened') {
                $section = CourseSection::where('semester_id', $row->semester_id)->where('course_id', $row->course_id)
                    ->where('section_type', 'requested')->where('status', 'Đang mở')->lockForUpdate()->find($data['section_id']);
                if (! $section || $section->enrollments()->registered()->count() >= $section->capacity) {
                    throw ValidationException::withMessages(['wish' => 'Chọn lớp nguyện vọng đúng môn, cùng kỳ và còn chỗ.']);
                }
                // Kiểm tra bằng cùng quy tắc với đăng ký thật, không giữ chỗ hoặc ghi danh thay sinh viên.
                DB::statement('CALL edu_check_enrollment(?, ?, @studyType, @gradeId)', [$row->student_id, $section->id]);
            }
            DB::table('study_requests')->where('id', $wish)->update([
                'status' => $data['decision'], 'section_id' => $section?->id, 'reviewed_by' => $request->user()->id,
            ]);
        }));

        return back()->with('success', $data['decision'] === 'opened' ? 'Đã gợi ý lớp. Sinh viên có thể đăng ký trong đợt mở.' : 'Đã từ chối nguyện vọng.');
    }
}
