<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $student = $user->student;
        $semester = Semester::where('is_active', true)->orderByDesc('start_date')->first();
        $sections = $student->sections()->wherePivot('status', Enrollment::REGISTERED)
            ->where('course_sections.semester_id', $semester?->id)->with(['course', 'lecturer', 'schedules'])->get();
        $creditTotal = $sections->sum('course.credits');
        $period = RegistrationPeriod::where('semester_id', $semester?->id)->currentlyOpen()->orderBy('end_date')->first();
        $inbox = $user->notifications()->published();
        $hasUnread = (clone $inbox)->wherePivot('is_read', false)->exists();
        $notices = $inbox->with('author')->orderByDesc('published_at')->orderByDesc('notifications.id')->limit(3)->get();

        $now = CarbonImmutable::now('Asia/Ho_Chi_Minh');
        $events = collect();
        if ($semester) {
            $termStart = CarbonImmutable::parse($semester->start_date->toDateString(), $now->timezone);
            $termEnd = CarbonImmutable::parse($semester->end_date->toDateString(), $now->timezone)->endOfDay();
            $firstPossibleStart = $now->max($termStart);

            foreach ($sections as $section) {
                foreach ($section->schedules as $slot) {
                    $start = $firstPossibleStart->startOfWeek(CarbonImmutable::MONDAY)
                        ->addDays($slot->day_of_week - 2)->setTimeFromTimeString($slot->start_time);
                    if ($start < $firstPossibleStart) {
                        $start = $start->addWeek();
                    }
                    if ($start <= $termEnd) {
                        $events->push(['start' => $start, 'section' => $section, 'slot' => $slot]);
                    }
                }
            }
        }
        $events = $events->sortBy('start')->take(3);
        $total = $student->total_program_credits;
        $progress = $total > 0 ? min(100, (int) round(100 * $student->accumulated_credits / $total)) : 0;

        return view('sinhvien.dashboard', compact(
            'student', 'semester', 'sections', 'creditTotal', 'period', 'hasUnread', 'notices', 'events', 'progress'
        ));
    }
}
