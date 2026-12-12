<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\SectionSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị trang Dashboard Giảng viên với dữ liệu thật từ MySQL
     */
    public function index(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);
        $activeSemester = $header['activeSemester'];

        $sectionsQuery = CourseSection::with(['course', 'semester', 'schedules'])
            ->where('lecturer_id', $lecturer->id);

        if ($activeSemester) {
            $sectionsQuery->where('semester_id', $activeSemester->id);
        }

        $mySections = $sectionsQuery->orderBy('section_code')->get();
        $sectionIds = $mySections->pluck('id');

        $soLopPhan = $mySections->count();

        $enrollmentCounts = Enrollment::whereIn('section_id', $sectionIds)
            ->where('status', 'Đã đăng ký')
            ->selectRaw('section_id, COUNT(*) as total')
            ->groupBy('section_id')
            ->pluck('total', 'section_id');

        $tongSinhVien = $enrollmentCounts->sum();

        $schedules = SectionSchedule::with(['section.course', 'section.semester'])
            ->whereIn('section_id', $sectionIds)
            ->orderBy('day_of_week')
            ->orderBy('start_period')
            ->get();

        $soBuoiDayTuan = $schedules->count();

        $lopCanCapNhatDiem = $mySections
            ->whereIn('grade_status', ['Chưa nhập', 'Đang nhập'])
            ->count();

        // Lịch dạy sắp tới trong tuần (tính ngày thực tế trong tuần hiện tại theo thứ)
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $monthNames = [
            1 => 'Tháng 1', 2 => 'Tháng 2', 3 => 'Tháng 3', 4 => 'Tháng 4',
            5 => 'Tháng 5', 6 => 'Tháng 6', 7 => 'Tháng 7', 8 => 'Tháng 8',
            9 => 'Tháng 9', 10 => 'Tháng 10', 11 => 'Tháng 11', 12 => 'Tháng 12',
        ];

        $lichDaySapToi = [];
        foreach ($schedules->take(4) as $sch) {
            $offsetDays = max(0, ((int) $sch->day_of_week) - 2);
            $sessionDate = $startOfWeek->copy()->addDays($offsetDays);
            $sec = $sch->section;
            $enrolledCount = (int) ($enrollmentCounts[$sch->section_id] ?? $sec->current_enrollment ?? 0);

            $lichDaySapToi[] = [
                'day' => $sessionDate->format('d'),
                'month' => $monthNames[(int) $sessionDate->format('n')] ?? ('Tháng ' . $sessionDate->format('n')),
                'course_name' => $sec->course->course_name ?? 'Học phần',
                'section_code' => $sec->section_code . ' · ' . ($sec->semester->semester_name ?? $header['semesterBadge']),
                'room' => $sch->room,
                'students_count' => $enrolledCount . ' sinh viên',
                'time' => $sch->start_time . '–' . $sch->end_time,
                'raw_code' => $sec->section_code,
            ];
        }

        // Tiến độ nhập điểm từng lớp cần xử lý
        $enteredCounts = Grade::whereIn('section_id', $sectionIds)
            ->whereNotNull('final_exam_score')
            ->whereNotNull('midterm_score')
            ->selectRaw('section_id, COUNT(*) as total')
            ->groupBy('section_id')
            ->pluck('total', 'section_id');

        $lopCanNhap = [];
        foreach ($mySections->whereIn('grade_status', ['Chưa nhập', 'Đang nhập', 'Đang mở'])->take(3) as $sec) {
            $totalSv = (int) ($enrollmentCounts[$sec->id] ?? $sec->current_enrollment ?? 0);
            $entered = (int) ($enteredCounts[$sec->id] ?? 0);
            $percent = $totalSv > 0 ? min(100, (int) round(($entered / $totalSv) * 100)) : 0;

            $dueDate = $activeSemester && $activeSemester->end_date
                ? Carbon::parse($activeSemester->end_date)->format('d/m/Y')
                : '30/01/2027';

            $lopCanNhap[] = [
                'name' => $sec->course->course_name ?? 'Học phần',
                'code' => $sec->section_code . ' · ' . ($sec->grade_status ?: 'Đang nhập'),
                'raw_code' => $sec->section_code,
                'badge' => $sec->grade_status === 'Chưa nhập' ? 'Chưa nhập' : 'Cần hoàn tất',
                'due_date' => $dueDate,
                'progress_text' => "{$entered} / {$totalSv}",
                'progress_percent' => $percent,
            ];
        }

        $thongBao = $this->lecturerNotificationsQuery($lecturer)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('giangvien.dashboard', array_merge($header, [
            'semesterName' => $header['semesterBadge'],
            'soLopPhan' => $soLopPhan,
            'tongSinhVien' => $tongSinhVien,
            'soBuoiDayTuan' => $soBuoiDayTuan,
            'lopCanCapNhatDiem' => $lopCanCapNhatDiem,
            'lichDaySapToi' => $lichDaySapToi,
            'lopCanNhap' => $lopCanNhap,
            'thongBao' => $thongBao,
        ]));
    }
}
