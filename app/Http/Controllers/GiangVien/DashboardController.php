<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Services\LichHocService;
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

        $lopCanCapNhatDiem = $mySections
            ->whereIn('grade_status', ['Chưa nhập', 'Trả lại', 'Đang nhập'])
            ->count();

        $now = Carbon::now('Asia/Ho_Chi_Minh');
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY);
        $sessions = app(LichHocService::class)->upcoming($request, $activeSemester);
        $soBuoiDayTuan = $sessions->whereBetween('starts_at', [$weekStart->toDateTimeString(), $weekStart->copy()->endOfWeek()->toDateTimeString()])->count();
        $lichDaySapToi = $sessions->where('starts_at', '>=', $now->toDateTimeString())->take(4)->map(function ($slot) use ($now, $weekStart, $enrollmentCounts, $header) {
            $date = Carbon::parse($slot->starts_at, $now->timezone);

            return [
                'day' => $date->format('d'), 'month' => 'Tháng '.$date->month, 'date' => $date,
                'week' => (int) $weekStart->diffInWeeks($date->copy()->startOfWeek(Carbon::MONDAY)),
                'course_name' => ($slot->kind === 'exam' ? 'Thi · ' : '').$slot->course_name,
                'section_code' => $slot->section_code.' · '.$header['semesterBadge'], 'raw_code' => $slot->section_code,
                'room' => $slot->room, 'students_count' => ($enrollmentCounts[$slot->section_id] ?? 0).' sinh viên',
                'time' => substr($slot->starts_at, 11, 5).'–'.substr($slot->ends_at, 11, 5),
            ];
        });

        // Tiến độ nhập điểm từng lớp cần xử lý
        $enteredCounts = Grade::completedCounts($sectionIds);

        $lopCanNhap = [];
        foreach ($mySections->whereIn('grade_status', ['Chưa nhập', 'Trả lại', 'Đang nhập', 'Đang mở'])->take(3) as $sec) {
            $totalSv = (int) ($enrollmentCounts[$sec->id] ?? 0);
            $entered = (int) ($enteredCounts[$sec->id] ?? 0);
            $percent = $totalSv > 0 ? min(100, (int) round(($entered / $totalSv) * 100)) : 0;

            $dueDate = $activeSemester && $activeSemester->end_date
                ? Carbon::parse($activeSemester->end_date)->format('d/m/Y')
                : 'Chưa xác định';

            $lopCanNhap[] = [
                'name' => $sec->course->course_name ?? 'Học phần',
                'code' => $sec->section_code.' · '.($sec->grade_status ?: 'Đang nhập'),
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
