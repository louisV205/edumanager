<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivity;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\SectionSchedule;
use App\Models\Semester;
use App\Services\LichHocService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LopHocPhanController extends Controller
{
    /**
     * Hiển thị danh sách lớp học phần thật từ MySQL
     */
    public function index(Request $request)
    {
        $screen = 'lop-hoc-phan';
        $keyword = trim((string) $request->query('q', ''));
        $semesterFilter = trim((string) $request->query('semester_id', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $query = CourseSection::with(['course', 'semester', 'lecturer', 'schedules'])
            ->withCount(['enrollments as occupied_count' => fn ($q) => $q->registered()])
            ->orderByDesc('id');

        if ($semesterFilter !== '') {
            $query->where('semester_id', (int) $semesterFilter);
        }

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('section_code', 'like', "%{$keyword}%")
                    ->orWhereHas('course', function ($sub) use ($keyword) {
                        $sub->where('course_name', 'like', "%{$keyword}%")
                            ->orWhere('course_code', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('lecturer', function ($sub) use ($keyword) {
                        $sub->where('fullname', 'like', "%{$keyword}%");
                    });
            });
        }

        $paginator = $query->paginate(10)->withQueryString();

        if ($paginator->currentPage() > $paginator->lastPage()) {
            return redirect()->to($paginator->url($paginator->lastPage()));
        }
        $planned = LichHocService::available()
            ? DB::table('section_sessions')->whereIn('section_id', $paginator->getCollection()->modelKeys())
                ->distinct()->pluck('section_id')->flip()
            : collect();
        $mapSection = function (CourseSection $sec) use ($planned): array {
            $firstSchedule = $sec->schedules->first();
            $scheduleText = $firstSchedule
                ? ($firstSchedule->day_of_week_text.' · Tiết '.$firstSchedule->start_period.'–'.$firstSchedule->end_period)
                : 'Chưa xếp lịch';
            $room = $firstSchedule ? $firstSchedule->room : 'Chưa xếp phòng';

            $semesterLabel = $sec->semester
                ? ($sec->semester->semester_code)
                : 'Chưa gắn học kỳ';

            return [
                'id' => $sec->id,
                'section_code' => $sec->section_code,
                'requested' => $sec->section_type === 'requested',
                'course_id' => $sec->course_id,
                'course_code' => $sec->course->course_code ?? '',
                'course_name' => $sec->course->course_name ?? 'Học phần',
                'credits' => $sec->course->credits ?? 0,
                'semester_id' => $sec->semester_id,
                'semester_label' => $semesterLabel,
                'lecturer_id' => $sec->lecturer_id,
                'lecturer_name' => $sec->lecturer->fullname ?? 'Chưa phân công',
                'schedule_text' => $scheduleText,
                'calendar_url' => $planned->has($sec->id) ? route('admin.lichhoc', [
                    'semester_id' => $sec->semester_id, 'section_id' => $sec->id, 'view' => 'term',
                ]) : null,
                'room' => $room,
                'current_enrollment' => $sec->occupied_count,
                'capacity' => $sec->capacity,
                'status' => $sec->status,
            ];
        };

        $sections = $paginator->getCollection()->map($mapSection)->all();

        $allSections = SectionSchedule::join('course_sections as sections', 'sections.id', '=', 'section_schedules.section_id')
            ->get(['sections.id', 'sections.semester_id', 'sections.lecturer_id', 'sections.section_code',
                'day_of_week_text', 'start_period', 'end_period', 'room'])
            ->map(fn ($slot) => [
                'id' => $slot->id, 'semester_id' => $slot->semester_id, 'lecturer_id' => $slot->lecturer_id,
                'section_code' => $slot->section_code, 'room' => $slot->room,
                'schedule_text' => $slot->day_of_week_text.' · Tiết '.$slot->start_period.'–'.$slot->end_period,
            ]);

        $totalCount = $paginator->total();
        $totalPages = max(1, $paginator->lastPage());
        $currentPage = $paginator->currentPage();
        $fromItem = $paginator->firstItem() ?? 0;
        $toItem = $paginator->lastItem() ?? 0;

        $courses = Course::orderBy('course_code')->get();
        $semesters = Semester::orderByDesc('start_date')->get();
        $lecturers = Lecturer::orderBy('fullname')->get();

        $scheduleOptions = array_keys($this->timeSlots());

        $dbRooms = SectionSchedule::distinct()->pluck('room')->filter()->values()->all();
        $roomOptions = array_values(array_unique(array_merge($dbRooms, [
            'Phòng A101', 'Phòng A201', 'Phòng A203', 'Phòng B101', 'Phòng B105',
            'Phòng B201', 'Phòng B3-501', 'Phòng C1-204', 'Phòng C301', 'Phòng C302',
        ])));

        return view('admin.lop-hoc-phan', compact(
            'screen',
            'sections',
            'allSections',
            'keyword',
            'semesterFilter',
            'statusFilter',
            'totalCount',
            'totalPages',
            'currentPage',
            'fromItem',
            'toItem',
            'courses',
            'semesters',
            'lecturers',
            'scheduleOptions',
            'roomOptions'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->save($request, new CourseSection(['grade_status' => 'Chưa nhập']));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return $this->save($request, CourseSection::findOrFail($id));
    }

    public function assign(Request $request, int $id): RedirectResponse
    {
        return $this->save($request, CourseSection::findOrFail($id), true);
    }

    private function save(Request $request, CourseSection $section, bool $assignOnly = false): RedirectResponse
    {
        $slots = $this->timeSlots();
        $hasCalendar = $section->exists && LichHocService::available()
            && DB::table('section_sessions')->where('section_id', $section->id)->exists();
        $rules = [
            'lecturer_id' => [$assignOnly ? 'required' : 'nullable', 'integer', 'exists:lecturers,id'],
            'schedule_text' => $hasCalendar ? ['sometimes', 'required', 'string'] : ['required', 'string', Rule::in(array_keys($slots))],
            'room' => [$hasCalendar ? 'sometimes' : 'required', 'string', 'max:50'],
        ];
        if (! $section->exists) {
            if (is_string($request->input('section_code'))) {
                $request->merge(['section_code' => strtoupper(trim($request->input('section_code')))]);
            }
            $rules += [
                'section_code' => ['required', 'string', 'max:30', Rule::unique('course_sections')],
                'course_id' => 'required|integer|exists:courses,id',
                'semester_id' => 'required|integer|exists:semesters,id',
            ];
        }
        if (! $assignOnly) {
            $rules['capacity'] = $section->section_type === 'requested'
                ? 'required|integer|min:1|max:10000' : 'required|integer|min:10|max:200';
            $rules['status'] = 'required|in:Đang mở,Sắp mở,Đã kết thúc';
        }
        $data = $request->validate($rules, [
            'section_code.required' => 'Hãy nhập mã lớp.',
            'section_code.max' => 'Mã lớp chỉ được dài tối đa 30 ký tự.',
            'section_code.unique' => 'Mã lớp đã tồn tại. Hãy chọn mã khác.',
            'course_id.*' => 'Hãy chọn môn học trong danh sách.',
            'semester_id.*' => 'Hãy chọn học kỳ trong danh sách.',
            'status.*' => 'Hãy chọn trạng thái lớp hợp lệ.',
            'room.*' => 'Hãy chọn phòng học, tối đa 50 ký tự.',
            'lecturer_id.*' => 'Vui lòng chọn giảng viên hợp lệ.',
            'schedule_text.*' => 'Vui lòng chọn lịch học hợp lệ.',
            'capacity.*' => $section->section_type === 'requested'
                ? 'Sĩ số tối đa phải là số nguyên từ 1 đến 10.000.' : 'Sĩ số tối đa phải là số nguyên từ 10 đến 200.',
        ]);
        if (! $section->exists) {
            $section->fill(collect($data)->only(['section_code', 'course_id', 'semester_id'])->all());
        }

        $save = fn () => DB::transaction(function () use ($request, $section, $slots, $data) {
            $semester = Semester::lockForUpdate()->findOrFail($section->semester_id);
            if ($section->exists) {
                $section = CourseSection::lockForUpdate()->findOrFail($section->id);
            }
            $section->fill(collect($data)->only(['capacity', 'status', 'lecturer_id'])->all());
            if (in_array($section->grade_status, [CourseSection::PENDING, CourseSection::APPROVED], true) && $section->isDirty('lecturer_id')) {
                throw ValidationException::withMessages(['lecturer_id' => 'Không thể đổi giảng viên khi bảng điểm đang chờ duyệt hoặc đã duyệt.']);
            }
            $section->current_enrollment = $section->exists ? $section->lockedEnrollmentCount() : 0;
            if ($section->capacity < $section->current_enrollment) {
                throw ValidationException::withMessages(['capacity' => 'Sĩ số tối đa thấp hơn số sinh viên đang học.']);
            }
            if ($section->status === 'Đang mở' && ($semester->status === 'Đã kết thúc' || $section->course->status !== Course::ACTIVE)) {
                throw ValidationException::withMessages(['status' => 'Không mở lớp cho học kỳ đã kết thúc hoặc môn ngừng sử dụng.']);
            }
            if ($section->isDirty('lecturer_id') && $section->lecturer_id && $section->lecturer->status !== 'Đang công tác') {
                throw ValidationException::withMessages(['lecturer_id' => 'Hãy chọn giảng viên đang công tác.']);
            }

            $planned = $section->exists && LichHocService::available() && DB::table('section_sessions')->where('section_id', $section->id)->exists();
            if ($planned) {
                $current = $section->schedules()->first();
                $label = $current ? $current->day_of_week_text.' · Tiết '.$current->start_period.'–'.$current->end_period : '';
                if ((isset($data['room']) && $data['room'] !== $current?->room)
                    || (isset($data['schedule_text']) && mb_strtolower($data['schedule_text']) !== mb_strtolower($label))) {
                    throw ValidationException::withMessages(['schedule' => 'Lớp đã có lịch theo ngày. Hãy đổi buổi hoặc phòng tại Quản lý lịch học.']);
                }
            } else {
                if (! isset($data['schedule_text'], $slots[$data['schedule_text']], $data['room'])) {
                    throw ValidationException::withMessages(['schedule_text' => 'Lịch học đã thay đổi. Hãy tải lại lớp và chọn lịch học.']);
                }
                $slot = $slots[$data['schedule_text']] + ['room' => $data['room']];
                $this->checkSchedule($section, $slot);
            }
            $section->save();
            if (! $planned) {
                $section->schedules()->updateOrCreate([], $slot);
            }
            AdminActivity::record($request->user(), $request->route()->getName(), $section);
        }, 3);

        if (LichHocService::available()) {
            LichHocService::save($save);
        } else {
            $save();
        }

        return redirect()->route('admin.lophocphan', $this->listFilters())->with('success', 'Đã lưu lớp '.$section->section_code.'.');
    }

    private function checkSchedule(CourseSection $section, array $slot): void
    {
        $others = SectionSchedule::with('section')
            ->where('day_of_week', $slot['day_of_week'])
            ->where('start_period', '<=', $slot['end_period'])
            ->where('end_period', '>=', $slot['start_period'])
            ->whereHas('section', fn ($q) => $q->where('semester_id', $section->semester_id)
                ->when($section->exists, fn ($query) => $query->whereKeyNot($section->id)))
            ->get();

        foreach ($others as $other) {
            $code = $other->section->section_code;
            if ($section->lecturer_id && (int) $section->lecturer_id === (int) $other->section->lecturer_id) {
                throw ValidationException::withMessages(['schedule' => "Giảng viên trùng lịch với lớp $code."]);
            }
            if (mb_strtolower($slot['room']) === mb_strtolower($other->room)) {
                throw ValidationException::withMessages(['schedule' => "Phòng đã được lớp $code sử dụng."]);
            }
        }

        if ($section->exists && $others->isNotEmpty()) {
            $conflict = Enrollment::registered()->whereIn('section_id', $others->pluck('section_id'))
                ->whereIn('student_id', $section->enrollments()->registered()->select('student_id'))->first();
            if ($conflict) {
                throw ValidationException::withMessages(['schedule' => 'Sinh viên đã đăng ký bị trùng với lớp '.$conflict->section->section_code.'.']);
            }
        }
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        DB::transaction(function () use ($request, $id) {
            $section = CourseSection::lockForUpdate()->findOrFail($id);
            $links = [
                'enrollments' => 'lịch sử đăng ký (kể cả lượt đã hủy)',
                'grades' => 'điểm',
                'grade_versions' => 'lịch sử nhập điểm',
                'attendance_records' => 'điểm danh',
                'notifications' => 'thông báo liên kết',
            ];
            if (LichHocService::available()) {
                $links['study_requests'] = 'nguyện vọng liên kết';
            }
            $reasons = [];
            foreach ($links as $table => $label) {
                if (DB::table($table)->where('section_id', $id)->exists()) {
                    $reasons[] = $label;
                }
            }
            if ($reasons) {
                throw ValidationException::withMessages(['delete' => "Không thể xóa lớp {$section->section_code} vì có ".implode(', ', $reasons).'. Lớp và lịch được giữ nguyên.']);
            }
            if (LichHocService::available()) {
                $sessions = DB::table('section_sessions')->where('section_id', $id);
                DB::table('session_changes')->whereIn('session_id', (clone $sessions)->select('id'))->delete();
                $sessions->delete();
                DB::table('schedule_change_requests')->where('section_id', $id)->delete();
            }
            $section->schedules()->delete();
            $section->delete();
            AdminActivity::record($request->user(), 'admin.lophocphan.destroy', $section);
        });

        return redirect()->route('admin.lophocphan', $this->listFilters())->with('success', 'Đã xóa lớp học phần và lịch đi kèm.');
    }

    private function timeSlots(): array
    {
        $days = [2 => 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy', 'Chủ Nhật'];
        $periods = [[1, 3, '07:00', '09:30'], [4, 6, '09:45', '12:15'], [7, 9, '13:00', '15:30']];
        $slots = [];
        foreach ($days as $number => $day) {
            foreach ($periods as [$first, $last, $start, $end]) {
                $slots["$day · Tiết {$first}–$last"] = [
                    'day_of_week' => $number, 'day_of_week_text' => $day,
                    'start_period' => $first, 'end_period' => $last,
                    'start_time' => $start, 'end_time' => $end,
                ];
            }
        }

        return $slots;
    }
}
