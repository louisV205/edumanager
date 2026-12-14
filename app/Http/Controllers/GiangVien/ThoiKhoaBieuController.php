<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ThoiKhoaBieuController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị Thời khóa biểu dạng lưới tuần từ MySQL
     */
    public function index(Request $request)
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);
        $activeSemester = $header['activeSemester'];

        // Tính tuần đang xem (?week=0 là tuần hiện tại, -1 tuần trước, +1 tuần sau)
        $weekOffset = (int) $request->query('week', 0);
        $monday = Carbon::now('Asia/Ho_Chi_Minh')->startOfWeek(Carbon::MONDAY)->addWeeks($weekOffset);
        $sunday = $monday->copy()->endOfWeek(Carbon::SUNDAY);
        $today = Carbon::today('Asia/Ho_Chi_Minh');

        $weekRange = $monday->format('d/m/Y').' – '.$sunday->format('d/m/Y');

        $dayNames = [
            2 => 'Thứ Hai',
            3 => 'Thứ Ba',
            4 => 'Thứ Tư',
            5 => 'Thứ Năm',
            6 => 'Thứ Sáu',
            7 => 'Thứ Bảy',
            8 => 'Chủ Nhật',
        ];

        $weekDateSubtitle = 'Thứ Hai, '.$monday->format('d/m').' – Chủ Nhật, '.$sunday->format('d/m/Y');

        $days = [];
        for ($dow = 2; $dow <= 8; $dow++) {
            $date = $monday->copy()->addDays($dow - 2);
            $days[] = [
                'name' => $dayNames[$dow],
                'number' => (int) $date->format('d'),
                'is_today' => $date->isSameDay($today),
                'day_of_week' => $dow,
            ];
        }

        $timeSlots = [
            ['time_start' => '07:00', 'time_end' => '09:30', 'slot_key' => 'ca1'],
            ['time_start' => '09:45', 'time_end' => '12:15', 'slot_key' => 'ca2'],
            ['time_start' => '13:00', 'time_end' => '15:30', 'slot_key' => 'ca3'],
        ];

        $sectionsQuery = CourseSection::with(['course', 'schedules'])
            ->where('lecturer_id', $lecturer->id);

        if ($activeSemester) {
            $sectionsQuery->where('semester_id', $activeSemester->id);
        }

        $mySections = $sectionsQuery->orderBy('section_code')->get();
        $selectedSection = $request->query('section');

        $filterClasses = $mySections->map(fn ($s) => [
            'code' => $s->section_code,
            'label' => $s->section_code.' · '.($s->course->course_name ?? 'Môn học'),
        ])->all();

        $grid = [
            'ca1' => [],
            'ca2' => [],
            'ca3' => [],
        ];

        $colors = ['', 'teal', 'purple', 'gold'];
        $colorIdx = 0;

        foreach ($mySections as $sec) {
            $colorClass = $colors[$colorIdx % count($colors)];
            $colorIdx++;

            if ($selectedSection && $selectedSection !== 'all' && $sec->section_code !== $selectedSection) {
                continue;
            }

            foreach ($sec->schedules as $sch) {
                $date = $monday->copy()->addDays($sch->day_of_week - 2)->toDateString();
                if ($date < $activeSemester->start_date->toDateString() || $date > $activeSemester->end_date->toDateString()) {
                    continue;
                }
                $slotKey = 'ca1';
                if ((int) $sch->start_period >= 7 || $sch->start_time >= '13:00') {
                    $slotKey = 'ca3';
                } elseif ((int) $sch->start_period >= 4 || $sch->start_time >= '09:30') {
                    $slotKey = 'ca2';
                }

                $grid[$slotKey][(int) $sch->day_of_week] = [
                    'course_name' => $sec->course->course_name ?? 'Học phần',
                    'section_code' => $sec->section_code,
                    'room' => $sch->room,
                    'teacher' => $lecturer->fullname,
                    'color_class' => $colorClass,
                ];
            }
        }

        return view('giangvien.thoi-khoa-bieu', array_merge($header, [
            'weekRange' => $weekRange,
            'weekDateSubtitle' => $weekDateSubtitle,
            'weekOffset' => $weekOffset,
            'days' => $days,
            'timeSlots' => $timeSlots,
            'grid' => $grid,
            'filterClasses' => $filterClasses,
            'selectedSection' => $selectedSection,
        ]));
    }
}
