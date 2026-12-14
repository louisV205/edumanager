<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Http\Request;

class LopHocPhanController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị danh sách lớp học phần được phân công từ MySQL
     */
    public function index(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);
        $activeSemester = $header['activeSemester'];

        $baseQuery = CourseSection::with(['course', 'semester', 'schedules'])
            ->where('lecturer_id', $lecturer->id);

        if ($activeSemester) {
            $baseQuery->where('semester_id', $activeSemester->id);
        }

        // Thống kê tổng quan học kỳ của giảng viên
        $allSemesterSections = (clone $baseQuery)->pluck('grade_status');
        $tongSoLop = $allSemesterSections->count();
        $lopCanCapNhatDiem = $allSemesterSections
            ->intersect(['Chưa nhập', 'Đang nhập'])
            ->count();

        // Lọc tìm kiếm theo từ khóa (mã lớp hoặc tên môn)
        if ($request->filled('keyword')) {
            $kw = trim((string) $request->query('keyword'));
            $baseQuery->where(function ($q) use ($kw) {
                $q->where('section_code', 'like', "%{$kw}%")
                    ->orWhereHas('course', function ($sub) use ($kw) {
                        $sub->where('course_name', 'like', "%{$kw}%")
                            ->orWhere('course_code', 'like', "%{$kw}%");
                    });
            });
        }

        // Lọc theo trạng thái nhập điểm
        $statusFilter = trim((string) $request->query('status', ''));
        if ($statusFilter !== '' && $statusFilter !== 'Tất cả tình trạng') {
            $baseQuery->where('grade_status', $statusFilter);
        }

        $sections = $baseQuery->orderBy('section_code')->paginate(10)->withQueryString();
        $sectionIds = $sections->pluck('id');

        $enrollmentCounts = Enrollment::whereIn('section_id', $sectionIds)
            ->where('status', 'Đã đăng ký')
            ->selectRaw('section_id, COUNT(*) as total')
            ->groupBy('section_id')
            ->pluck('total', 'section_id');

        $enteredCounts = Grade::completedCounts($sectionIds);

        $danhSachLop = [];
        foreach ($sections as $sec) {
            $sch = $sec->schedules->first();
            $scheduleDay = $sch
                ? ($sch->day_of_week_text.' · '.$sch->start_time.'–'.$sch->end_time)
                : 'Chưa xếp lịch';
            $room = $sch ? $sch->room : 'Chưa có phòng';

            $totalStudents = (int) ($enrollmentCounts[$sec->id] ?? 0);
            $enteredCount = (int) ($enteredCounts[$sec->id] ?? 0);
            $percent = $totalStudents > 0 ? min(100, (int) round(($enteredCount / $totalStudents) * 100)) : 0;

            $statusClass = match ($sec->grade_status) {
                'Chưa nhập' => 'pending',
                'Đã hoàn tất', 'Đã khóa', 'Đã công bố' => 'done',
                default => '',
            };

            $gradeText = $totalStudents === 0
                ? 'Chưa có sinh viên'
                : ($enteredCount > 0 ? "{$enteredCount} / {$totalStudents} SV" : "0 / {$totalStudents} SV");

            $danhSachLop[] = [
                'id' => $sec->id,
                'class_code' => $sec->section_code,
                'course_name' => $sec->course->course_name ?? 'Học phần',
                'teacher' => 'Giảng viên: '.$lecturer->fullname,
                'term' => $sec->semester->semester_name ?? ($activeSemester->semester_name ?? 'Chưa có học kỳ'),
                'year' => $sec->semester->academic_year ?? ($activeSemester->academic_year ?? '—'),
                'schedule_day' => $scheduleDay,
                'room' => $room,
                'current_enrollment' => $totalStudents,
                'capacity' => $sec->capacity,
                'grade_status' => $sec->grade_status ?? 'Chưa nhập',
                'status_class' => $statusClass,
                'grade_text' => $gradeText,
                'progress_percent' => $percent,
            ];
        }

        return view('giangvien.lop-hoc-phan', array_merge($header, [
            'semesterName' => $activeSemester->semester_name ?? 'Chưa có học kỳ',
            'academicYear' => $activeSemester->academic_year ?? '—',
            'tongSoLop' => $tongSoLop,
            'lopCanCapNhatDiem' => $lopCanCapNhatDiem,
            'sections' => $sections,
            'danhSachLop' => $danhSachLop,
        ]));
    }
}
