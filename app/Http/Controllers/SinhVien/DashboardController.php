<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Services\AcademicResultsService;
use App\Services\HocPhiService;
use App\Services\LichHocService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AcademicResultsService $results): View
    {
        $user = $request->user();
        $student = $user->student;
        $semester = Semester::orderByDesc('is_active')->orderByDesc('start_date')->orderByDesc('id')->first();
        ['registered' => $sections, 'cumulative' => $cumulative] = $results->forStudent($student, $semester);
        $sections->load(['lecturer', 'schedules']);
        $creditTotal = $sections->sum('course.credits');
        $period = RegistrationPeriod::where('semester_id', $semester?->id)->currentlyOpen()->orderBy('end_date')->first();
        $inbox = $user->notifications()->published()->wherePivotNull('archived_at');
        $hasUnread = $user->hasUnreadNotifications();
        $notices = $inbox->with('author')->orderByDesc('published_at')->orderByDesc('notifications.id')->limit(3)->get();

        $now = CarbonImmutable::now('Asia/Ho_Chi_Minh');
        $byId = $sections->keyBy('id');
        $events = app(LichHocService::class)->upcoming($request, $semester)
            ->where('starts_at', '>=', $now->toDateTimeString())->take(3)->map(fn ($event) => [
                'section' => $byId[$event->section_id], 'start' => CarbonImmutable::parse($event->starts_at, $now->timezone),
                'slot' => (object) ['start_time' => substr($event->starts_at, 11), 'end_time' => substr($event->ends_at, 11), 'room' => $event->room],
            ]);
        $total = $student->total_program_credits;
        $progress = $total > 0 ? min(100, (int) round(100 * $cumulative['passed'] / $total)) : 0;

        $bill = $semester && HocPhiService::available()
            ? app(HocPhiService::class)->ledger($semester->id)->where('s.id', $student->id)->first() : null;

        return view('sinhvien.dashboard', compact(
            'student', 'semester', 'sections', 'creditTotal', 'period', 'hasUnread', 'notices', 'events', 'cumulative', 'progress', 'bill'
        ));
    }
}
