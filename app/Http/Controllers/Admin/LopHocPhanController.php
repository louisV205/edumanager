<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lecturer;
use App\Models\SectionSchedule;
use App\Models\Semester;
use Illuminate\Http\Request;

class LopHocPhanController extends Controller
{
    /**
     * Danh sách giảng viên mẫu
     */
    protected function getDefaultLecturers(): array
    {
        return [
            'Nguyễn Minh Anh',
            'Nguyễn Hoàng Long',
            'Trần Thu Hương',
            'Phạm Đức Lâm',
            'Trần Quốc Nam',
        ];
    }

    /**
     * Danh sách môn học mẫu
     */
    protected function getDefaultCourses(): array
    {
        return [
            ['code' => 'WEB302', 'name' => 'Lập trình Web', 'credits' => 3],
            ['code' => 'DBI202', 'name' => 'Cơ sở dữ liệu', 'credits' => 3],
            ['code' => 'MAT101', 'name' => 'Toán cao cấp 1', 'credits' => 3],
            ['code' => 'ENG101', 'name' => 'Tiếng Anh cơ bản', 'credits' => 2],
            ['code' => 'PRG201', 'name' => 'Lập trình hướng đối tượng', 'credits' => 3],
            ['code' => 'NET203', 'name' => 'Mạng máy tính', 'credits' => 3],
            ['code' => 'SYS301', 'name' => 'Phân tích và thiết kế hệ thống', 'credits' => 3],
            ['code' => 'STA102', 'name' => 'Xác suất thống kê', 'credits' => 2],
        ];
    }

    /**
     * Danh sách lớp học phần mẫu chuẩn Figma
     */
    protected function getDefaultSections(): array
    {
        return [
            ['id' => 1,  'section_code' => 'WEB302.01', 'course_code' => 'WEB302', 'course_name' => 'Lập trình Web', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Nguyễn Minh Anh',   'schedule_text' => 'Thứ 2 · Tiết 1–2', 'room' => 'Phòng B2-402', 'current_enrollment' => 36, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 2,  'section_code' => 'DBI202.03', 'course_code' => 'DBI202', 'course_name' => 'Cơ sở dữ liệu', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Nguyễn Hoàng Long', 'schedule_text' => 'Thứ 3 · Tiết 4–6', 'room' => 'Phòng C1-205', 'current_enrollment' => 35, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 3,  'section_code' => 'MAT101.02', 'course_code' => 'MAT101', 'course_name' => 'Toán cao cấp 1', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Trần Thu Hương',    'schedule_text' => 'Thứ 4 · Tiết 1–3', 'room' => 'Phòng A3-301', 'current_enrollment' => 42, 'capacity' => 45, 'status' => 'Đang mở'],
            ['id' => 4,  'section_code' => 'ENG101.05', 'course_code' => 'ENG101', 'course_name' => 'Tiếng Anh cơ bản', 'credits' => 2, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Phạm Đức Lâm',      'schedule_text' => 'Thứ 5 · Tiết 7–9', 'room' => 'Phòng D1-108', 'current_enrollment' => 29, 'capacity' => 35, 'status' => 'Đang mở'],
            ['id' => 5,  'section_code' => 'PRG201.01', 'course_code' => 'PRG201', 'course_name' => 'Lập trình hướng đối tượng', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Nguyễn Minh Anh', 'schedule_text' => 'Thứ 6 · Tiết 1–3', 'room' => 'Phòng B2-305', 'current_enrollment' => 40, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 6,  'section_code' => 'NET203.02', 'course_code' => 'NET203', 'course_name' => 'Mạng máy tính', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Trần Quốc Nam',     'schedule_text' => 'Thứ 7 · Tiết 7–9', 'room' => 'Phòng C2-201', 'current_enrollment' => 31, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 7,  'section_code' => 'SYS301.01', 'course_code' => 'SYS301', 'course_name' => 'Phân tích và thiết kế hệ thống', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Nguyễn Hoàng Long', 'schedule_text' => 'Thứ 2 · Tiết 1–2', 'room' => 'Phòng B1-402', 'current_enrollment' => 27, 'capacity' => 35, 'status' => 'Sắp mở'],
            ['id' => 8,  'section_code' => 'STA102.04', 'course_code' => 'STA102', 'course_name' => 'Xác suất thống kê', 'credits' => 2, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Trần Thu Hương', 'schedule_text' => 'Thứ 4 · Tiết 4–6', 'room' => 'Phòng A2-203', 'current_enrollment' => 33, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 9,  'section_code' => 'WEB302.02', 'course_code' => 'WEB302', 'course_name' => 'Lập trình Web', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Phạm Đức Lâm',      'schedule_text' => 'Thứ 5 · Tiết 1–3', 'room' => 'Phòng B2-403', 'current_enrollment' => 36, 'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 10, 'section_code' => 'DBI202.01', 'course_code' => 'DBI202', 'course_name' => 'Cơ sở dữ liệu', 'credits' => 3, 'semester_label' => 'HK2 · 2025–2026', 'lecturer_name' => 'Nguyễn Minh Anh',   'schedule_text' => 'Thứ 6 · Tiết 4–6', 'room' => 'Phòng C1-204', 'current_enrollment' => 39, 'capacity' => 40, 'status' => 'Đã kết thúc'],
            ['id' => 11, 'section_code' => 'WEB302.03', 'course_code' => 'WEB302', 'course_name' => 'Lập trình Web', 'credits' => 3, 'semester_label' => 'HK1 · 2026–2027', 'lecturer_name' => 'Nguyễn Hoàng Long', 'schedule_text' => 'Thứ 7 · Tiết 7–9', 'room' => 'Phòng B3-501', 'current_enrollment' => 0,  'capacity' => 40, 'status' => 'Đang mở'],
            ['id' => 12, 'section_code' => 'MAT101.01', 'course_code' => 'MAT101', 'course_name' => 'Toán cao cấp 1', 'credits' => 3, 'semester_label' => 'HK2 · 2025–2026', 'lecturer_name' => 'Trần Thu Hương',    'schedule_text' => 'Thứ 3 · Tiết 1–3', 'room' => 'Phòng A3-302', 'current_enrollment' => 44, 'capacity' => 45, 'status' => 'Đã kết thúc'],
        ];
    }

    /**
     * Tải danh sách lớp học phần (ưu tiên MySQL, fallback sang Session)
     */
    protected function loadAllSections(): array
    {
        try {
            $rows = CourseSection::with(['course', 'semester', 'lecturer', 'schedules'])
                ->orderBy('id')
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(function ($sec) {
                    $firstSchedule = $sec->schedules->first();
                    $scheduleText = $firstSchedule
                        ? ($firstSchedule->day_of_week_text . ' · Tiết ' . $firstSchedule->start_period . '–' . $firstSchedule->end_period)
                        : 'Thứ 2 · Tiết 1–3';
                    $room = $firstSchedule ? $firstSchedule->room : 'Phòng A203';

                    $semName = $sec->semester ? $sec->semester->semester_name : 'Học kỳ 1';
                    $semShort = str_contains($semName, '2') ? 'HK2' : 'HK1';
                    $semYear = $sec->semester ? $sec->semester->academic_year : '2026–2027';

                    return [
                        'id' => $sec->id,
                        'section_code' => $sec->section_code,
                        'course_code' => $sec->course->course_code ?? 'WEB302',
                        'course_name' => $sec->course->course_name ?? 'Môn học',
                        'credits' => $sec->course->credits ?? 3,
                        'semester_label' => $semShort . ' · ' . $semYear,
                        'lecturer_name' => $sec->lecturer->fullname ?? 'Chưa phân công',
                        'schedule_text' => $scheduleText,
                        'room' => $room,
                        'current_enrollment' => $sec->current_enrollment,
                        'capacity' => $sec->capacity,
                        'status' => $sec->status,
                    ];
                })->all();
            }
        } catch (\Exception $e) {
            // MySQL chưa bật -> sử dụng dữ liệu session dự phòng
        }

        if (!session()->has('admin_sections')) {
            session(['admin_sections' => $this->getDefaultSections()]);
        }

        return session('admin_sections');
    }

    /**
     * Hiển thị danh sách lớp học phần kèm tìm kiếm, lọc học kỳ/trạng thái và phân trang
     */
    public function index(Request $request)
    {
        $userName = session('user_name', 'Trần Thu Hà');
        $userInitials = 'TH';
        $userRoleLabel = 'Phòng Đào tạo · Quản trị viên';

        $keyword = trim((string) $request->query('q', ''));
        $semesterFilter = trim((string) $request->query('semester', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $allSections = $this->loadAllSections();

        $filtered = array_values(array_filter($allSections, function ($item) use ($keyword, $semesterFilter, $statusFilter) {
            if ($semesterFilter !== '' && ($item['semester_label'] ?? '') !== $semesterFilter) {
                return false;
            }
            if ($statusFilter !== '' && ($item['status'] ?? '') !== $statusFilter) {
                return false;
            }
            if ($keyword !== '') {
                $haystack = mb_strtolower(
                    ($item['section_code'] ?? '') . ' ' .
                    ($item['course_code'] ?? '') . ' ' .
                    ($item['course_name'] ?? '') . ' ' .
                    ($item['lecturer_name'] ?? '')
                );
                if (!str_contains($haystack, mb_strtolower($keyword))) {
                    return false;
                }
            }
            return true;
        }));

        $perPage = 10;
        $totalCount = count($filtered);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));
        $currentPage = max(1, min((int) $request->query('page', 1), $totalPages));
        $offset = ($currentPage - 1) * $perPage;
        $sections = array_slice($filtered, $offset, $perPage);

        $fromItem = $totalCount > 0 ? $offset + 1 : 0;
        $toItem = min($offset + $perPage, $totalCount);

        $lecturers = $this->getDefaultLecturers();
        $courses = $this->getDefaultCourses();
        $semesters = ['HK1 · 2026–2027', 'HK2 · 2026–2027', 'HK2 · 2025–2026'];
        $scheduleOptions = [
            'Thứ 2 · Tiết 1–2',
            'Thứ 2 · Tiết 1–3',
            'Thứ 3 · Tiết 4–6',
            'Thứ 4 · Tiết 1–3',
            'Thứ 4 · Tiết 4–6',
            'Thứ 5 · Tiết 1–3',
            'Thứ 5 · Tiết 7–9',
            'Thứ 6 · Tiết 1–3',
            'Thứ 6 · Tiết 4–6',
            'Thứ 7 · Tiết 7–9',
        ];
        $roomOptions = [
            'Phòng B2-402',
            'Phòng C1-205',
            'Phòng A3-301',
            'Phòng D1-108',
            'Phòng B2-305',
            'Phòng C2-201',
            'Phòng B1-402',
            'Phòng A2-203',
            'Phòng B2-403',
            'Phòng C1-204',
            'Phòng B3-501',
        ];

        return view('admin.lop-hoc-phan', compact(
            'userName',
            'userInitials',
            'userRoleLabel',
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
            'lecturers',
            'courses',
            'semesters',
            'scheduleOptions',
            'roomOptions'
        ));
    }

    /**
     * Tạo lớp học phần mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_code' => 'required|string|max:30',
            'course_code' => 'required|string|max:20',
            'semester_label' => 'required|string|max:40',
            'lecturer_name' => 'required|string|max:100',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:40',
            'capacity' => 'required|integer|min:10|max:200',
            'status' => 'required|in:Đang mở,Sắp mở,Đã kết thúc',
        ]);

        $sectionCode = strtoupper(trim($validated['section_code']));
        $courseInfo = collect($this->getDefaultCourses())->firstWhere('code', $validated['course_code'])
            ?? ['code' => $validated['course_code'], 'name' => 'Học phần ' . $validated['course_code'], 'credits' => 3];

        try {
            $course = Course::where('course_code', $courseInfo['code'])->first();
            $semester = Semester::first();
            $lecturer = Lecturer::where('fullname', $validated['lecturer_name'])->first();

            if ($course && $semester) {
                $sec = CourseSection::updateOrCreate(
                    ['section_code' => $sectionCode],
                    [
                        'course_id' => $course->id,
                        'semester_id' => $semester->id,
                        'lecturer_id' => $lecturer?->id,
                        'capacity' => (int) $validated['capacity'],
                        'current_enrollment' => 0,
                        'status' => $validated['status'],
                        'grade_status' => 'Chưa nhập',
                    ]
                );
                [$dayText, $dayNum, $pStart, $pEnd] = $this->parseScheduleText($validated['schedule_text']);
                SectionSchedule::updateOrCreate(
                    ['section_id' => $sec->id],
                    [
                        'day_of_week' => $dayNum,
                        'day_of_week_text' => $dayText,
                        'start_period' => $pStart,
                        'end_period' => $pEnd,
                        'room' => $validated['room'],
                    ]
                );
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_sections', $this->getDefaultSections());
        $maxId = empty($list) ? 0 : max(array_column($list, 'id'));
        array_unshift($list, [
            'id' => $maxId + 1,
            'section_code' => $sectionCode,
            'course_code' => $courseInfo['code'],
            'course_name' => $courseInfo['name'],
            'credits' => $courseInfo['credits'],
            'semester_label' => $validated['semester_label'],
            'lecturer_name' => $validated['lecturer_name'],
            'schedule_text' => $validated['schedule_text'],
            'room' => $validated['room'],
            'current_enrollment' => 0,
            'capacity' => (int) $validated['capacity'],
            'status' => $validated['status'],
        ]);
        session(['admin_sections' => $list]);

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã tạo lớp học phần {$sectionCode} thành công.");
    }

    /**
     * Chỉnh sửa thông tin lớp học phần
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'lecturer_name' => 'required|string|max:100',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:40',
            'capacity' => 'nullable|integer|min:10|max:200',
            'status' => 'nullable|in:Đang mở,Sắp mở,Đã kết thúc',
        ]);

        try {
            $sec = CourseSection::find($id);
            if ($sec) {
                $lecturer = Lecturer::where('fullname', $validated['lecturer_name'])->first();
                $sec->lecturer_id = $lecturer?->id;
                if (!empty($validated['capacity'])) {
                    $sec->capacity = (int) $validated['capacity'];
                }
                if (!empty($validated['status'])) {
                    $sec->status = $validated['status'];
                }
                $sec->save();

                [$dayText, $dayNum, $pStart, $pEnd] = $this->parseScheduleText($validated['schedule_text']);
                SectionSchedule::updateOrCreate(
                    ['section_id' => $sec->id],
                    [
                        'day_of_week' => $dayNum,
                        'day_of_week_text' => $dayText,
                        'start_period' => $pStart,
                        'end_period' => $pEnd,
                        'room' => $validated['room'],
                    ]
                );
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_sections', $this->getDefaultSections());
        $updatedCode = '';
        foreach ($list as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['lecturer_name'] = $validated['lecturer_name'];
                $item['schedule_text'] = $validated['schedule_text'];
                $item['room'] = $validated['room'];
                if (!empty($validated['capacity'])) {
                    $item['capacity'] = (int) $validated['capacity'];
                }
                if (!empty($validated['status'])) {
                    $item['status'] = $validated['status'];
                }
                $updatedCode = $item['section_code'];
                break;
            }
        }
        session(['admin_sections' => $list]);

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã cập nhật thông tin lớp học phần {$updatedCode}.");
    }

    /**
     * Phân công giảng viên và lịch học cho lớp học phần
     */
    public function assign(Request $request, $id)
    {
        $validated = $request->validate([
            'lecturer_name' => 'required|string|max:100',
            'schedule_text' => 'required|string|max:60',
            'room' => 'required|string|max:40',
        ]);

        try {
            $sec = CourseSection::find($id);
            if ($sec) {
                $lecturer = Lecturer::where('fullname', $validated['lecturer_name'])->first();
                $sec->lecturer_id = $lecturer?->id;
                $sec->save();

                [$dayText, $dayNum, $pStart, $pEnd] = $this->parseScheduleText($validated['schedule_text']);
                SectionSchedule::updateOrCreate(
                    ['section_id' => $sec->id],
                    [
                        'day_of_week' => $dayNum,
                        'day_of_week_text' => $dayText,
                        'start_period' => $pStart,
                        'end_period' => $pEnd,
                        'room' => $validated['room'],
                    ]
                );
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_sections', $this->getDefaultSections());
        $assignedCode = '';
        foreach ($list as &$item) {
            if ((int) $item['id'] === (int) $id) {
                $item['lecturer_name'] = $validated['lecturer_name'];
                $item['schedule_text'] = $validated['schedule_text'];
                $item['room'] = $validated['room'];
                $assignedCode = $item['section_code'];
                break;
            }
        }
        session(['admin_sections' => $list]);

        return redirect()->route('admin.lophocphan')
            ->with('success', "Đã phân công giảng viên {$validated['lecturer_name']} cho lớp {$assignedCode}.");
    }

    /**
     * Xóa lớp học phần
     */
    public function destroy($id)
    {
        try {
            $sec = CourseSection::find($id);
            if ($sec) {
                $sec->delete();
            }
        } catch (\Exception $e) {
            // Fallback session
        }

        $list = session('admin_sections', $this->getDefaultSections());
        $list = array_values(array_filter($list, fn ($item) => (int) $item['id'] !== (int) $id));
        session(['admin_sections' => $list]);

        return redirect()->route('admin.lophocphan')
            ->with('success', 'Đã gỡ lớp học phần khỏi danh sách mở.');
    }

    protected function parseScheduleText(string $text): array
    {
        $dayMap = [
            'Thứ 2' => 2,
            'Thứ 3' => 3,
            'Thứ 4' => 4,
            'Thứ 5' => 5,
            'Thứ 6' => 6,
            'Thứ 7' => 7,
            'Chủ Nhật' => 8,
        ];
        $dayText = 'Thứ 2';
        $dayNum = 2;
        foreach ($dayMap as $label => $num) {
            if (str_contains($text, $label)) {
                $dayText = $label;
                $dayNum = $num;
                break;
            }
        }
        preg_match('/(\d+)\D+(\d+)/', $text, $m);
        $pStart = isset($m[1]) ? (int) $m[1] : 1;
        $pEnd = isset($m[2]) ? (int) $m[2] : 3;

        return [$dayText, $dayNum, $pStart, $pEnd];
    }
}
