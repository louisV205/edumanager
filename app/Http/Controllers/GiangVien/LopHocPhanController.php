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

        $enrollmentsBySection = Enrollment::with(['student.user'])
            ->whereIn('section_id', $sectionIds)
            ->where('status', 'Đã đăng ký')
            ->orderBy('id')
            ->get()
            ->groupBy('section_id');

        $gradesBySection = Grade::whereIn('section_id', $sectionIds)
            ->get()
            ->groupBy('section_id');

        $enteredCounts = Grade::completedCounts($sectionIds);

        $danhSachLop = [];
        foreach ($sections as $sec) {
            $sch = $sec->schedules->first();
            $scheduleDay = $sch
                ? ($sch->day_of_week_text.' · '.$sch->start_time.'–'.$sch->end_time)
                : 'Chưa xếp lịch';
            $room = $sch ? $sch->room : 'Chưa có phòng';

            $secEnrollments = $enrollmentsBySection->get($sec->id, collect());
            $secGrades = $gradesBySection->get($sec->id, collect())->keyBy('student_id');

            $totalStudents = $secEnrollments->count();
            $enteredCount = (int) ($enteredCounts[$sec->id] ?? 0);
            $percent = $totalStudents > 0 ? min(100, (int) round(($enteredCount / $totalStudents) * 100)) : 0;

            $statusClass = match ($sec->grade_status) {
                'Chưa nhập' => 'pending',
                'Đã hoàn tất', 'Chờ duyệt', 'Đã duyệt', 'Đã khóa', 'Đã công bố' => 'done',
                default => '',
            };

            $gradeText = $totalStudents === 0
                ? 'Chưa có sinh viên'
                : ($enteredCount > 0 ? "{$enteredCount} / {$totalStudents} SV" : "0 / {$totalStudents} SV");

            $credits = $sec->course?->credits ?? 0;
            $dept = $sec->course?->department ?: $lecturer->department;
            $courseMeta = ($credits > 0 ? "{$credits} tín chỉ" : 'Học phần')
                .($dept ? " · {$dept}" : '');

            $studentsList = [];
            foreach ($secEnrollments->values() as $idx => $enr) {
                $sv = $enr->student;
                if (! $sv) {
                    continue;
                }
                $g = $secGrades->get($sv->id);
                $scoreSummary = ($g && $g->final_score !== null)
                    ? number_format((float) $g->final_score, 2).' ('.($g->letter_grade ?? '—').')'
                    : 'Chưa đủ điểm';

                $studentsList[] = [
                    'stt' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'student_code' => $sv->student_code,
                    'fullname' => $sv->fullname,
                    'class_major' => $sv->classname ?: ($sv->major ?: '—'),
                    'email' => $sv->user?->email ?? '—',
                    'score_summary' => $scoreSummary,
                    'has_full_score' => (bool) ($g && $g->final_score !== null),
                ];
            }

            $danhSachLop[] = [
                'id' => $sec->id,
                'class_code' => $sec->section_code,
                'course_name' => $sec->course->course_name ?? 'Học phần',
                'course_meta' => $courseMeta,
                'term' => $sec->semester?->shortName() ?? $activeSemester?->shortName() ?? 'Chưa có học kỳ',
                'year' => $sec->semester->academic_year ?? ($activeSemester->academic_year ?? '—'),
                'schedule_day' => $scheduleDay,
                'room' => $room,
                'current_enrollment' => $totalStudents,
                'capacity' => $sec->capacity,
                'grade_status' => $sec->grade_status ?? 'Chưa nhập',
                'status_class' => $statusClass,
                'grade_text' => $gradeText,
                'progress_percent' => $percent,
                'students_list' => $studentsList,
            ];
        }

        return view('giangvien.lop-hoc-phan', array_merge($header, [
            'semesterName' => $activeSemester?->shortName() ?? 'Chưa có học kỳ',
            'academicYear' => $activeSemester->academic_year ?? '—',
            'tongSoLop' => $tongSoLop,
            'lopCanCapNhatDiem' => $lopCanCapNhatDiem,
            'sections' => $sections,
            'danhSachLop' => $danhSachLop,
        ]));
    }
}
