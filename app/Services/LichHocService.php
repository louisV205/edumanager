<?php

namespace App\Services;

use App\Models\CourseSection;
use App\Models\Semester;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LichHocService
{
    public static function available(): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        $request = app()->bound('request') ? app('request') : null;
        $key = 'lichhoc.available.'.DB::getDefaultConnection();

        if ($request && $request->attributes->has($key)) {
            return (bool) $request->attributes->get($key);
        }

        $available = Schema::hasTable('section_sessions');
        $request?->attributes->set($key, $available);

        return $available;
    }

    public static function save(callable $action): mixed
    {
        abort_unless(self::available(), 503, 'Cần nâng cấp cơ sở dữ liệu lịch học MySQL.');

        try {
            return $action();
        } catch (QueryException $e) {
            $message = match ($e->errorInfo[1] ?? null) {
                1644 => $e->errorInfo[2],
                1062 => 'Dữ liệu này đã tồn tại. Hãy kiểm tra lại danh sách.',
                1205, 1213 => 'Lịch đang được cập nhật. Vui lòng thử lại.',
                default => throw $e,
            };
            throw ValidationException::withMessages(['lich_hoc' => $message]);
        }
    }

    public function terms(Request $request): array
    {
        $user = $request->user();
        $today = CarbonImmutable::today('Asia/Ho_Chi_Minh');
        $cutoff = $today->subYearNoOverflow();
        $terms = Semester::query();
        if (! $user->isAdmin()) {
            $terms->where('end_date', '>=', $cutoff->toDateString())
                ->where(function ($q) use ($user, $today) {
                    $q->where('is_active', true)
                        ->orWhere('start_date', '<=', $today->toDateString())
                        ->orWhereHas('sections', function ($classes) use ($user) {
                            $classes->where('status', '<>', 'Đã hủy');
                            if ($user->isStudent()) {
                                $classes->whereHas('enrollments', fn ($e) => $e->registered()->where('student_id', $user->student->id));
                            } else {
                                $classes->where('lecturer_id', $user->lecturer->id);
                            }
                        });
                });
        }
        $semesters = $terms->orderByDesc('start_date')->get();
        $semester = $semesters->firstWhere('id', $request->integer('semester_id'))
            ?? $semesters->firstWhere('is_active', true) ?? $semesters->first();

        return compact('semesters', 'semester', 'today', 'cutoff');
    }

    public function calendar(Request $request): array
    {
        $user = $request->user();
        $admin = $user->isAdmin();
        $teacher = $user->isLecturer();
        $dated = self::available();
        $terms = $this->terms($request);
        $today = $terms['today'];
        $semester = $terms['semester'];
        $first = $semester ? CarbonImmutable::parse($semester->start_date->toDateString(), $today->timezone) : $today;
        $last = $semester ? CarbonImmutable::parse($semester->end_date->toDateString(), $today->timezone) : $today;
        if (! $admin && $first->lt($terms['cutoff'])) {
            $first = $terms['cutoff'];
        }
        $input = $request->string('week')->toString();
        $date = $today->betweenIncluded($first, $last) ? $today : $first;
        if (preg_match('/^\d{4}-\d\d-\d\d$/D', $input) && CarbonImmutable::canBeCreatedFromFormat($input, 'Y-m-d')) {
            $date = CarbonImmutable::parse($input, $today->timezone);
        }
        $outside = false;
        if ($teacher && preg_match('/^-?\d{1,4}$/D', $input)) {
            $date = $today->addWeeks((int) $input);
            $outside = $date->startOfWeek()->gt($last) || $date->endOfWeek()->lt($first);
        }
        $week = $date->max($first)->min($last)->startOfWeek(CarbonImmutable::MONDAY);
        $whole = $request->query('view') === 'term';
        $from = $whole ? $first : $week->max($first);
        $to = $whole ? $last : $week->addDays(6)->min($last);
        $sections = $this->sections($user, $semester, $dated);
        $selected = $sections->firstWhere('id', $request->integer('section_id'));
        if (! $selected && $teacher && $request->filled('section')) {
            $selected = $sections->firstWhere('section_code', $request->string('section')->toString());
        }
        $classes = $selected ? collect([$selected]) : $sections;
        $holidays = $dated ? DB::table('campus_holidays')
            ->whereBetween('closed_on', [$from->toDateString(), $to->toDateString()])->pluck('reason', 'closed_on') : collect();
        $events = collect();
        if ($dated && $classes->isNotEmpty()) {
            $events = DB::table('v_section_calendar')->whereIn('section_id', $classes->pluck('id'))
                ->where('starts_at', '>=', $from->toDateString())->where('starts_at', '<', $to->addDay()->toDateString())
                ->orderBy('starts_at')->orderBy('section_code')->get();
        }

        // Các lớp cũ chỉ có mẫu ca tuần. Không lặp mẫu khi lớp đã có buổi theo ngày.
        if (! $admin) {
            foreach ($classes->reject(fn ($item) => $item->has_calendar) as $item) {
                foreach ($item->schedules as $slot) {
                    $day = $from->addDays(($slot->day_of_week - 1 - $from->dayOfWeekIso + 7) % 7);
                    for (; $day->lte($to); $day = $day->addWeek()) {
                        if ($holidays->has($day->toDateString())) {
                            continue;
                        }
                        $events->push((object) [
                            'session_id' => null, 'section_id' => $item->id, 'section_code' => $item->section_code,
                            'course_name' => $item->course?->course_name, 'room' => $slot->room, 'kind' => 'lesson',
                            'section_type' => $item->section_type ?? 'regular', 'is_provisional' => true,
                            'starts_at' => $day->toDateString().' '.$slot->start_time,
                            'ends_at' => $day->toDateString().' '.$slot->end_time, 'status' => 'scheduled', 'note' => null,
                        ]);
                    }
                }
            }
        }
        if ($outside && ! $whole) {
            $events = collect();
        }
        $events = $events->sortBy('starts_at')->values();
        $days = $events->groupBy(fn ($event) => substr($event->starts_at, 0, 10));
        $changes = collect();
        if ($dated && ($admin || $teacher)) {
            $changes = DB::table('schedule_change_requests as r')
                ->join('lecturers as l', 'l.id', '=', 'r.lecturer_id')
                ->leftJoin('section_sessions as s', fn ($join) => $join->on('s.section_id', '=', 'r.section_id')->on('s.session_no', '=', 'r.session_no'))
                ->whereIn('r.section_id', $sections->keys())
                ->when($teacher, fn ($q) => $q->where('r.lecturer_id', $user->lecturer->id))
                ->orderByRaw("r.status='pending' DESC")->orderByDesc('r.id')
                ->get(['r.*', 'l.fullname', 's.starts_at', 's.room']);
        }
        $route = $admin ? 'admin.lichhoc' : ($teacher ? 'giangvien.thoikhoabieu' : 'sinhvien.thoikhoabieu');

        return $terms + compact('admin', 'teacher', 'dated', 'first', 'last', 'from', 'to', 'week', 'whole', 'sections', 'classes', 'selected', 'events', 'days', 'changes', 'holidays', 'route');
    }

    public function upcoming(Request $request, ?Semester $semester): Collection
    {
        if (! $semester || $semester->end_date->toDateString() < now('Asia/Ho_Chi_Minh')->toDateString()) {
            return collect();
        }
        $calendar = $this->calendar($request->duplicate(['view' => 'term', 'semester_id' => $semester->id]));

        return $calendar['events']->where('status', 'scheduled')->filter(fn ($event) => $calendar['sections'][$event->section_id]->semester_id === $semester->id);
    }

    public function export(array $page): StreamedResponse
    {
        return CsvDownload::make('thoi-khoa-bieu-'.$page['from']->toDateString().'.csv',
            ['Mã lớp', 'Môn học', 'Bắt đầu', 'Kết thúc', 'Phòng', 'Loại', 'Trạng thái', 'Giảng viên'],
            $page['events']->map(fn ($e) => [$e->section_code, $e->course_name, $e->starts_at, $e->ends_at, $e->room,
                $e->kind === 'exam' ? 'Thi' : 'Học', match ($e->status) {
                    'paused' => 'Tạm ngưng','cancelled' => 'Đã hủy',default => $e->is_provisional ? 'Dự kiến' : 'Đã xếp'
                },
                $page['sections'][$e->section_id]->lecturer?->fullname]));
    }

    private function sections(User $user, ?Semester $semester, bool $dated): Collection
    {
        $query = CourseSection::where('semester_id', $semester?->id)->where('status', '<>', 'Đã hủy')
            ->with(['lecturer', 'course', 'schedules']);
        if ($user->isStudent()) {
            $query->whereHas('enrollments', fn ($e) => $e->registered()->where('student_id', $user->student->id));
        } elseif ($user->isLecturer()) {
            $query->where('lecturer_id', $user->lecturer->id);
        }
        if ($dated) {
            $query->select('course_sections.*')->selectSub(DB::table('section_sessions')
                ->whereColumn('section_id', 'course_sections.id')->selectRaw('1')->limit(1), 'has_calendar');
        }

        return $query->orderBy('section_code')->get()->keyBy('id');
    }
}
