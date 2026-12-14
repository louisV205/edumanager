<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\Student;
use App\Services\CsvDownload;
use App\Services\DangKyHocPhanService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return view('sinhvien.dang-ky', compact(
            'student', 'semesters', 'semester', 'period', 'sections', 'keyword', 'department', 'credits',
            'departments', 'creditOptions', 'registered', 'registeredIds', 'gradedIds', 'creditTotal'
        ));
    }

    public function store(Request $request, CourseSection $section, DangKyHocPhanService $service): RedirectResponse|JsonResponse
    {
        $student = $request->user()->student;
        try {
            $service->dangKy($student, $section->id);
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

    public function schedule(Request $request): View|StreamedResponse
    {
        $student = $request->user()->student;
        [$semesters, $semester] = $this->hocKy($request);
        $registered = $this->lopDaDangKy($student, $semester);
        $sectionId = $request->integer('section_id');
        $classes = $sectionId ? $registered->where('id', $sectionId) : $registered;
        $today = CarbonImmutable::now('Asia/Ho_Chi_Minh')->startOfDay();
        $termStart = $semester?->start_date->toDateString();
        $termEnd = $semester?->end_date->toDateString();
        $defaultDay = $termStart && $termEnd && ($today->toDateString() < $termStart || $today->toDateString() > $termEnd)
            ? CarbonImmutable::parse($termStart, $today->timezone)
            : $today;
        $dayInput = $request->string('week')->toString();
        $weekStart = (CarbonImmutable::canBeCreatedFromFormat($dayInput, 'Y-m-d')
            ? CarbonImmutable::createFromFormat('!Y-m-d', $dayInput, $today->timezone) : $defaultDay)->startOfWeek();
        $weekEnd = $weekStart->addDays(6);

        $days = [];
        foreach (['Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy', 'Chủ Nhật'] as $index => $label) {
            $days[$index + 2] = ['label' => $label, 'date' => $weekStart->addDays($index)];
        }

        $slots = [];
        $events = [];
        foreach ($classes as $section) {
            foreach ($section->schedules as $slot) {
                $date = $days[$slot->day_of_week]['date'] ?? null;
                if (! $date || ! $termStart || ! $termEnd || $date->toDateString() < $termStart || $date->toDateString() > $termEnd) {
                    continue;
                }
                $start = $date->setTimeFromTimeString($slot->start_time);
                $row = $start->format('H:i').'–'.$date->setTimeFromTimeString($slot->end_time)->format('H:i');
                $event = ['section' => $section, 'slot' => $slot, 'start' => $start];
                $slots[$row][$slot->day_of_week][] = $event;
                $events[] = $event;
            }
        }
        ksort($slots);
        $orderedEvents = collect($events)->sortBy('start');
        if ($request->query('export') === 'csv') {
            return CsvDownload::make('thoi-khoa-bieu-'.$weekStart->toDateString().'.csv', [
                'Ngày', 'Bắt đầu', 'Kết thúc', 'Mã lớp', 'Môn học', 'Phòng', 'Giảng viên',
            ], $orderedEvents->map(fn (array $event) => [
                $event['start']->toDateString(), $event['start']->format('H:i'),
                $event['start']->setTimeFromTimeString($event['slot']->end_time)->format('H:i'),
                $event['section']->section_code, $event['section']->course?->course_name,
                $event['slot']->room, $event['section']->lecturer?->fullname,
            ]));
        }
        $nextClass = $orderedEvents->first(fn (array $event) => $event['start']->isFuture());
        $activeDays = collect($events)->pluck('slot.day_of_week')->map(fn ($day) => (int) $day)->unique()->all();
        $freeDays = array_diff_key($days, array_flip($activeDays));
        $creditTotal = $classes->sum(fn (CourseSection $section) => $section->course?->credits ?? 0);

        return view('sinhvien.thoi-khoa-bieu', compact(
            'student', 'semesters', 'semester', 'registered', 'classes', 'sectionId', 'today', 'weekStart', 'weekEnd', 'days',
            'slots', 'events', 'nextClass', 'freeDays', 'creditTotal'
        ));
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
