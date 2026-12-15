<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\Student;
use App\Services\DangKyHocPhanService;
use App\Services\HocPhiService;
use App\Services\LichHocService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PDOException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HocPhanController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        [$semesters, $semester] = $this->hocKy($request);
        $query = CourseSection::where('semester_id', $semester?->id)->openForRegistration();
        $keyword = $request->string('q')->trim()->limit(100, '')->toString();
        $department = $request->string('department')->toString();
        $credits = $request->integer('credits');

        if ($keyword !== '') {
            $query->where(function ($search) use ($keyword) {
                $search->where('section_code', 'like', "%{$keyword}%")
                    ->orWhereHas('course', fn ($course) => $course->where('course_code', 'like', "%{$keyword}%")
                        ->orWhere('course_name', 'like', "%{$keyword}%"));
            });
        }
        if ($department !== '') {
            $query->whereHas('course', fn ($course) => $course->where('department', $department));
        }
        if ($credits > 0) {
            $query->whereHas('course', fn ($course) => $course->where('credits', $credits));
        }

        $sections = $query->with(['course', 'lecturer', 'schedules'])
            ->withCount(['enrollments as occupied_count' => fn ($enrollments) => $enrollments->registered()])
            ->orderBy('section_code')->paginate(10)->withQueryString();

        $registered = $this->lopDaDangKy($student, $semester);
        $gradedIds = $student->grades()->pluck('section_id')->all();
        $registeredIds = $registered->modelKeys();
        $creditTotal = $registered->sum(fn (CourseSection $section) => $section->course?->credits ?? 0);
        $period = RegistrationPeriod::where('semester_id', $semester?->id)->currentlyOpen()->orderBy('end_date')->orderBy('id')->first();
        $courseOptions = Course::where('status', Course::ACTIVE)->whereHas('sections', fn ($sections) => $sections
            ->where('semester_id', $semester?->id)->where('status', 'Đang mở'))->get(['department', 'credits']);
        $departments = $courseOptions->pluck('department')->filter()->unique()->sort();
        $creditOptions = $courseOptions->pluck('credits')->filter()->unique()->sort();

        $options = collect();
        $wishes = collect();
        if (LichHocService::available() && $semester && $semester->end_date->toDateString() >= now('Asia/Ho_Chi_Minh')->toDateString()) {
            $options = DB::table('v_study_options as o')->join('courses as c', 'c.id', '=', 'o.course_id')
                ->where('o.student_id', $student->id)->where('o.semester_id', $semester->id)
                ->where('c.status', 'Đang sử dụng')->get(['o.*', 'c.course_name', 'c.course_code'])->keyBy('course_id');
            $wishes = DB::table('study_requests as r')->leftJoin('course_sections as cs', 'cs.id', '=', 'r.section_id')
                ->where('r.student_id', $student->id)->where('r.semester_id', $semester->id)
                ->get(['r.*', 'cs.section_code', 'cs.status as class_status'])->keyBy('course_id');
        }

        $billed = HocPhiService::available() && DB::table('tuition_invoices')->where('student_id', $student->id)->where('semester_id', $semester?->id)->exists();

        return view('sinhvien.dang-ky', compact(
            'student', 'semesters', 'semester', 'period', 'sections', 'keyword', 'department', 'credits',
            'departments', 'creditOptions', 'registered', 'registeredIds', 'gradedIds', 'creditTotal', 'options', 'wishes', 'billed'
        ));
    }

    public function store(Request $request, CourseSection $section, DangKyHocPhanService $service): RedirectResponse|JsonResponse
    {
        $student = $request->user()->student;
        try {
            if (LichHocService::available()) {
                LichHocService::save(fn () => $service->dangKy($student, $section->id));
            } else {
                $service->dangKy($student, $section->id);
            }
        } catch (PDOException $exception) {
            report($exception);

            return $this->phanHoi($request, $section, 'Không thể lưu đăng ký. Vui lòng thử lại.', false);
        }

        $response = $this->phanHoi($request, $section, 'Đã đăng ký lớp '.$section->section_code.'.');
        if ($response instanceof RedirectResponse) {
            $response->with('registered_schedule_url', route('sinhvien.thoikhoabieu', [
                'semester_id' => $section->semester_id,
                'section_id' => $section->id,
            ]));
        }

        return $response;
    }

    public function destroy(Request $request, CourseSection $section, DangKyHocPhanService $service): RedirectResponse|JsonResponse
    {
        $student = $request->user()->student;
        try {
            $service->huyDangKy($student, $section->id);
        } catch (PDOException $exception) {
            report($exception);

            return $this->phanHoi($request, $section, 'Không thể hủy đăng ký. Vui lòng thử lại.', false);
        }

        return $this->phanHoi($request, $section, 'Đã hủy đăng ký lớp '.$section->section_code.'.');
    }

    public function wish(Request $request): RedirectResponse
    {
        $student = $request->user()->student;
        abort_unless($student->canEnroll(), 403);
        $data = $request->validate(['semester_id' => 'required|integer', 'course_id' => 'required|integer']);
        LichHocService::save(fn () => DB::transaction(function () use ($student, $data) {
            $semester = Semester::whereDate('end_date', '>=', now('Asia/Ho_Chi_Minh')->toDateString())
                ->lockForUpdate()->findOrFail($data['semester_id']);
            $option = DB::table('v_study_options')->where($data)->where('student_id', $student->id)
                ->whereIn('course_id', Course::where('status', 'Đang sử dụng')->select('id'))->first();
            if (! $option || $student->sections()->where('semester_id', $semester->id)->where('course_id', $data['course_id'])
                ->where('course_sections.status', '<>', 'Đã hủy')->wherePivot('status', Enrollment::REGISTERED)->exists()) {
                throw ValidationException::withMessages(['course_id' => 'Bạn không đủ điều kiện hoặc đã đăng ký môn này trong kỳ.']);
            }
            DB::table('study_requests')->insert($data + ['student_id' => $student->id,
                'study_type' => $option->study_type, 'previous_grade_id' => $option->grade_id]);
        }));

        return back()->with('success', 'Đã gửi nguyện vọng đến Phòng Đào tạo.');
    }

    public function schedule(Request $request, LichHocService $service): View|StreamedResponse
    {
        $student = $request->user()->student;
        $page = $service->calendar($request);
        if ($request->query('export') === 'csv') {
            return $service->export($page);
        }
        $sectionId = $page['selected']?->id;

        return view('sinhvien.thoi-khoa-bieu', $page + compact('student', 'sectionId'));
    }

    private function hocKy(Request $request): array
    {
        $semesters = Semester::orderByDesc('start_date')->get();
        $selected = $semesters->firstWhere('id', $request->integer('semester_id'))
            ?? $semesters->firstWhere('is_active', true)
            ?? $semesters->first();

        return [$semesters, $selected];
    }

    private function lopDaDangKy(Student $student, ?Semester $semester): Collection
    {
        return $student->sections()->wherePivot('status', Enrollment::REGISTERED)
            ->where('course_sections.semester_id', $semester?->id)
            ->with(['course', 'lecturer', 'schedules'])->orderBy('section_code')->get();
    }

    private function phanHoi(Request $request, CourseSection $section, string $message, bool $success = true): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $success ? 200 : 500);
        }

        return redirect()->route('sinhvien.dangky', ['semester_id' => $section->semester_id])
            ->with($success ? 'success' : 'error', $message);
    }
}
