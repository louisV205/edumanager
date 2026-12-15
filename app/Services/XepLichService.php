<?php

namespace App\Services;

use App\Models\CourseSection;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class XepLichService
{
    public const SLOT_RULES = [
        'date' => 'required|date_format:Y-m-d',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'room' => 'required|string|max:50',
    ];

    public const PLAN_RULES = self::SLOT_RULES + [
        'session_count' => 'required|integer|min:1|max:365',
        'lecturer_id' => 'required|integer|exists:lecturers,id',
    ];

    public function slot(array $data): array
    {
        return [
            'starts_at' => $data['date'].' '.$data['start_time'],
            'ends_at' => $data['date'].' '.$data['end_time'],
            'room' => $data['room'],
        ];
    }

    /**
     * Lưu lớp, mẫu tuần và lịch ngày trong giao dịch của bên gọi.
     * edu_build_calendar tự COMMIT nên không dùng khi đang mở lớp mới.
     */
    public function generate(CourseSection $section, array $data, int $admin): void
    {
        $id = $section->id;
        if ($section->status === 'Đã hủy' || DB::table('section_sessions')->where('section_id', $id)->exists()) {
            throw ValidationException::withMessages(['section_id' => 'Lớp đã hủy hoặc đã có lịch. Hãy chỉnh từng buổi.']);
        }
        $term = $section->semester()->lockForUpdate()->firstOrFail();
        $first = CarbonImmutable::parse($data['date'], 'Asia/Ho_Chi_Minh');
        $end = $term->end_date->toDateString();
        if ($data['date'] < $term->start_date->toDateString() || $data['date'] > $end) {
            throw ValidationException::withMessages(['date' => 'Buổi đầu phải thuộc học kỳ của lớp.']);
        }
        $section->session_count = $data['session_count'];
        $section->lecturer_id = $data['lecturer_id'];
        $section->save();
        $slot = $section->schedules()->orderBy('id')->firstOrNew();
        $slot->fill([
            'day_of_week' => $first->dayOfWeekIso + 1,
            'day_of_week_text' => $first->locale('vi')->isoFormat('dddd'),
            'start_time' => $data['start_time'], 'end_time' => $data['end_time'], 'room' => $data['room'],
        ]);
        $slot->section_id = $id;
        $slot->save();
        $slots = $section->schedules()->orderBy('start_time')->get()->groupBy('day_of_week');
        $closed = DB::table('campus_holidays')->whereBetween('closed_on', [$data['date'], $end])->pluck('closed_on')->flip();
        $number = 0;
        for ($day = $first; $day->toDateString() <= $end; $day = $day->addDay()) {
            $date = $day->toDateString();
            if (isset($closed[$date])) {
                continue;
            }
            foreach ($slots->get($day->dayOfWeekIso + 1, []) as $weekly) {
                $row = ['section_id' => $id, 'session_no' => ++$number, 'updated_by' => $admin,
                    'starts_at' => $date.' '.$weekly->start_time, 'ends_at' => $date.' '.$weekly->end_time,
                    'room' => $weekly->room];
                DB::table('section_sessions')->insert($row);
                if ($number === (int) $section->session_count) {
                    do {
                        $day = $day->addWeek();
                    } while (isset($closed[$day->toDateString()]));
                    if ($day->toDateString() > $end) {
                        break 2;
                    }
                    $row['session_no'] = 0;
                    $row['starts_at'] = $day->toDateString().' '.$weekly->start_time;
                    $row['ends_at'] = $day->toDateString().' '.$weekly->end_time;
                    DB::table('section_sessions')->insert($row);

                    return;
                }
            }
        }
        throw ValidationException::withMessages(['date' => 'Không đủ tuần cho các buổi học và buổi thi. Hãy chọn ngày sớm hơn hoặc giảm số buổi.']);
    }
}
