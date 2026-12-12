<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lecturer;
use App\Models\SectionSchedule;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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

        $mapSection = function (CourseSection $sec): array {
            $firstSchedule = $sec->schedules->first();
            $scheduleText = $firstSchedule
                ? ($firstSchedule->day_of_week_text . ' · Tiết ' . $firstSchedule->start_period . '–' . $firstSchedule->end_period)
                : 'Chưa xếp lịch';
            $room = $firstSchedule ? $firstSchedule->room : 'Chưa xếp phòng';

            $semesterLabel = $sec->semester
                ? ($sec->semester->semester_code)
                : 'Chưa gắn học kỳ';

            return [
                'id' => $sec->id,
                'section_code' => $sec->section_code,
                'course_id' => $sec->course_id,
                'course_code' => $sec->course->course_code ?? '',
                'course_name' => $sec->course->course_name ?? 'Học phần',
                'credits' => $sec->course->credits ?? 0,
                'semester_id' => $sec->semester_id,
                'semester_label' => $semesterLabel,
                'lecturer_id' => $sec->lecturer_id,
                'lecturer_name' => $sec->lecturer->fullname ?? 'Chưa phân công',
                'schedule_text' => $scheduleText,
                'room' => $room,
                'current_enrollment' => $sec->current_enrollment,
                'capacity' => $sec->capacity,
                'status' => $sec->status,
            ];
        };

        $sections = $paginator->getCollection()->map($mapSection)->all();

        // Danh sách rút gọn để JS kiểm tra xung đột lịch trực tiếp trên modal
        $allSections = CourseSection::with(['lecturer', 'schedules'])
            ->get()
            ->map(function (CourseSection $sec) {
                $sch = $sec->schedules->first();
                return [
                    'id' => $sec->id,
                    'section_code' => $sec->section_code,
                    'semester_id' => $sec->semester_id,
                    'lecturer_id' => $sec->lecturer_id,
                    'lecturer_name' => $sec->lecturer->fullname ?? '',
                    'schedule_text' => $sch ? ($sch->day_of_week_text . ' · Tiết ' . $sch->start_period . '–' . $sch->end_period) : '',
                    'room' => $sch?->room ?? '',
                ];
            })->all();

        $totalCount = $paginator->total();
        $totalPages = max(1, $paginator->lastPage());
        $currentPage = $paginator->currentPage();
        $fromItem = $paginator->firstItem() ?? 0;
        $toItem = $paginator->lastItem() ?? 0;

        $courses = Course::orderBy('course_code')->get();
        $semesters = Semester::orderByDesc('start_date')->get();
        $lecturers = Lecturer::orderBy('fullname')->get();

        $scheduleOptions = [
            'Thứ Hai · Tiết 1–3',
            'Thứ Hai · Tiết 4–6',
            'Thứ Ba · Tiết 1–3',
            'Thứ Ba · Tiết 7–9',
            'Thứ Tư · Tiết 4–6',
            'Thứ Năm · Tiết 4–6',
            'Thứ Năm · Tiết 7–9',
            'Thứ Sáu · Tiết 1–3',
            'Thứ Sáu · Tiết 4–6',
            'Thứ Bảy · Tiết 7–9',
        ];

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

    /**
     * Tạo lớp học phần mới và lưu vào MySQL (kiểm tra trùng mã lớp & xung đột lịch)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_code' => ['required', 'string', 'max:30', Rule::unique('course_sections', 'section_code')],
            'course_id' => 'required|exists:courses,id',
            'semester_id' => 'required|exists:semesters,id',
            'lecturer_id' => 'nullable|exists:lecturers,id',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:50',
            'capacity' => 'required|integer|min:10|max:200',
            'status' => 'required|in:Đang mở,Sắp mở,Đã kết thúc',
        ], [
            'section_code.unique' => 'Mã lớp học phần này đã tồn tại.',
            'course_id.exists' => 'Môn học không hợp lệ.',
            'semester_id.exists' => 'Học kỳ không hợp lệ.',
        ]);

        $sectionCode = strtoupper(trim($validated['section_code']));
        [$dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime] = $this->parseScheduleText($validated['schedule_text']);

        if ($conflict = $this->findScheduleConflict(
            null,
            (int) $validated['semester_id'],
            !empty($validated['lecturer_id']) ? (int) $validated['lecturer_id'] : null,
            $dayNum,
            $pStart,
            $pEnd,
            trim($validated['room'])
        )) {
            return back()->withInput()->withErrors(['schedule' => $conflict]);
        }

        DB::transaction(function () use ($sectionCode, $validated, $dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime) {
            $sec = CourseSection::create([
                'course_id' => (int) $validated['course_id'],
                'semester_id' => (int) $validated['semester_id'],
                'lecturer_id' => !empty($validated['lecturer_id']) ? (int) $validated['lecturer_id'] : null,
                'section_code' => $sectionCode,
                'capacity' => (int) $validated['capacity'],
                'current_enrollment' => 0,
                'status' => $validated['status'],
                'grade_status' => 'Chưa nhập',
            ]);

            SectionSchedule::create([
                'section_id' => $sec->id,
                'day_of_week' => $dayNum,
                'day_of_week_text' => $dayText,
                'start_period' => $pStart,
                'end_period' => $pEnd,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'room' => trim($validated['room']),
            ]);
        });

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã tạo lớp học phần {$sectionCode} thành công vào cơ sở dữ liệu.");
    }

    /**
     * Chỉnh sửa thông tin lớp học phần trong MySQL
     */
    public function update(Request $request, $id)
    {
        $sec = CourseSection::findOrFail($id);

        $validated = $request->validate([
            'lecturer_id' => 'nullable|exists:lecturers,id',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:50',
            'capacity' => 'required|integer|min:10|max:200',
            'status' => 'required|in:Đang mở,Sắp mở,Đã kết thúc',
        ]);

        if ((int) $validated['capacity'] < (int) $sec->current_enrollment) {
            return back()->withErrors([
                'capacity' => "Sĩ số tối đa ({$validated['capacity']}) không được nhỏ hơn số sinh viên đã đăng ký ({$sec->current_enrollment}).",
            ]);
        }

        [$dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime] = $this->parseScheduleText($validated['schedule_text']);

        if ($conflict = $this->findScheduleConflict(
            $sec->id,
            $sec->semester_id,
            !empty($validated['lecturer_id']) ? (int) $validated['lecturer_id'] : null,
            $dayNum,
            $pStart,
            $pEnd,
            trim($validated['room'])
        )) {
            return back()->withErrors(['schedule' => $conflict]);
        }

        DB::transaction(function () use ($sec, $validated, $dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime) {
            $sec->update([
                'lecturer_id' => !empty($validated['lecturer_id']) ? (int) $validated['lecturer_id'] : null,
                'capacity' => (int) $validated['capacity'],
                'status' => $validated['status'],
            ]);

            SectionSchedule::updateOrCreate(
                ['section_id' => $sec->id],
                [
                    'day_of_week' => $dayNum,
                    'day_of_week_text' => $dayText,
                    'start_period' => $pStart,
                    'end_period' => $pEnd,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'room' => trim($validated['room']),
                ]
            );
        });

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã cập nhật thông tin lớp học phần {$sec->section_code}.");
    }

    /**
     * Phân công giảng viên và lịch học cho lớp học phần (có kiểm tra trùng lịch)
     */
    public function assign(Request $request, $id)
    {
        $sec = CourseSection::findOrFail($id);

        $validated = $request->validate([
            'lecturer_id' => 'required|exists:lecturers,id',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:50',
        ]);

        [$dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime] = $this->parseScheduleText($validated['schedule_text']);

        if ($conflict = $this->findScheduleConflict(
            $sec->id,
            $sec->semester_id,
            (int) $validated['lecturer_id'],
            $dayNum,
            $pStart,
            $pEnd,
            trim($validated['room'])
        )) {
            return back()->withErrors(['schedule' => $conflict]);
        }

        $lecturer = Lecturer::findOrFail($validated['lecturer_id']);

        DB::transaction(function () use ($sec, $lecturer, $validated, $dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime) {
            $sec->lecturer_id = $lecturer->id;
            $sec->save();

            SectionSchedule::updateOrCreate(
                ['section_id' => $sec->id],
                [
                    'day_of_week' => $dayNum,
                    'day_of_week_text' => $dayText,
                    'start_period' => $pStart,
                    'end_period' => $pEnd,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'room' => trim($validated['room']),
                ]
            );
        });

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã phân công giảng viên {$lecturer->fullname} cho lớp {$sec->section_code}.");
    }

    /**
     * Xóa lớp học phần (kiểm tra ràng buộc sinh viên đã đăng ký & bảng điểm)
     */
    public function destroy($id)
    {
        $sec = CourseSection::findOrFail($id);

        if ($sec->enrollments()->where('status', 'Đã đăng ký')->exists()) {
            return redirect()->route('admin.lophocphan')
                ->withErrors(['delete' => "Không thể xóa lớp {$sec->section_code} vì đã có sinh viên đăng ký học."]);
        }

        if ($sec->grades()->exists()) {
            return redirect()->route('admin.lophocphan')
                ->withErrors(['delete' => "Không thể xóa lớp {$sec->section_code} vì đã phát sinh dữ liệu điểm."]);
        }

        $code = $sec->section_code;
        $sec->delete();

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã gỡ lớp học phần {$code} khỏi cơ sở dữ liệu.");
    }

    /**
     * Kiểm tra trùng lịch giảng viên hoặc trùng phòng học trong cùng học kỳ
     */
    protected function findScheduleConflict(?int $ignoreSectionId, int $semesterId, ?int $lecturerId, int $dayOfWeek, int $startPeriod, int $endPeriod, string $room): ?string
    {
        $conflicts = SectionSchedule::with('section')
            ->where('day_of_week', $dayOfWeek)
            ->where('start_period', '<=', $endPeriod)
            ->where('end_period', '>=', $startPeriod)
            ->whereHas('section', function ($q) use ($semesterId, $ignoreSectionId) {
                $q->where('semester_id', $semesterId);
                if ($ignoreSectionId !== null) {
                    $q->where('id', '!=', $ignoreSectionId);
                }
            })
            ->get();

        foreach ($conflicts as $other) {
            if ($lecturerId && (int) $other->section->lecturer_id === $lecturerId) {
                return "Xung đột lịch giảng viên: Giảng viên đã có lịch dạy lớp {$other->section->section_code} cùng khung giờ.";
            }
            if (mb_strtolower($other->room) === mb_strtolower($room)) {
                return "Xung đột phòng học: {$room} đã được sử dụng cho lớp {$other->section->section_code} cùng khung giờ.";
            }
        }

        return null;
    }

    protected function parseScheduleText(string $text): array
    {
        $dayMap = [
            'Thứ Hai' => [2, 'Thứ Hai'],
            'Thứ 2' => [2, 'Thứ Hai'],
            'Thứ Ba' => [3, 'Thứ Ba'],
            'Thứ 3' => [3, 'Thứ Ba'],
            'Thứ Tư' => [4, 'Thứ Tư'],
            'Thứ 4' => [4, 'Thứ Tư'],
            'Thứ Năm' => [5, 'Thứ Năm'],
            'Thứ 5' => [5, 'Thứ Năm'],
            'Thứ Sáu' => [6, 'Thứ Sáu'],
            'Thứ 6' => [6, 'Thứ Sáu'],
            'Thứ Bảy' => [7, 'Thứ Bảy'],
            'Thứ 7' => [7, 'Thứ Bảy'],
            'Chủ Nhật' => [8, 'Chủ Nhật'],
        ];

        $dayNum = 2;
        $dayText = 'Thứ Hai';
        foreach ($dayMap as $key => [$num, $label]) {
            if (mb_stripos($text, $key) !== false) {
                $dayNum = $num;
                $dayText = $label;
                break;
            }
        }

        preg_match('/Tiết\s*(\d+)\D+(\d+)/u', $text, $m);
        $pStart = isset($m[1]) ? (int) $m[1] : 1;
        $pEnd = isset($m[2]) ? (int) $m[2] : 3;

        $startTime = $pStart >= 7 ? '13:00' : ($pStart >= 4 ? '09:45' : '07:00');
        $endTime = $pEnd >= 7 ? '15:30' : ($pEnd >= 4 ? '12:15' : '09:30');

        return [$dayText, $dayNum, $pStart, $pEnd, $startTime, $endTime];
    }
}
