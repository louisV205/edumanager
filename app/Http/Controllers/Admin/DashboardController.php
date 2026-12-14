<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivity;
use App\Models\Course;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request): View
    {
        return view('admin.dashboard-preview', ['screen' => 'dashboard', ...$this->data($request)]);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->data($request));
    }

    private function data(Request $request): array
    {
        $input = $request->validate([
            'semester_id' => ['nullable', 'integer', 'exists:semesters,id'],
        ], [
            'semester_id.integer' => 'Mã học kỳ không hợp lệ.',
            'semester_id.exists' => 'Học kỳ đã chọn không tồn tại.',
        ]);

        /** @var Collection<int, Semester> $semesters */
        $semesters = Semester::orderByDesc('start_date')->orderByDesc('id')->get();
        $selected = isset($input['semester_id'])
            ? $semesters->firstWhere('id', (int) $input['semester_id'])
            : ($semesters->firstWhere('is_active', true) ?? $semesters->first());
        $periods = RegistrationPeriod::where('semester_id', $selected?->id);
        $gateOpen = RegistrationPeriod::gateIsOpen();
        $receiving = (clone $periods)->currentlyOpen($gateOpen)->exists();

        /** @var Collection<int, AdminActivity> $activities */
        $activities = AdminActivity::orderByDesc('id')->limit(20)->get();

        return [
            'semester' => $selected ? [
                'id' => $selected->id,
                'label' => $selected->semester_name.' · '.$selected->academic_year,
                'status' => $selected->status,
                'start_date' => $selected->start_date?->format('Y-m-d'),
                'end_date' => $selected->end_date?->format('Y-m-d'),
                'display_range' => $selected->start_date->format('d/m/Y').' – '.$selected->end_date->format('d/m/Y'),
            ] : null,
            'semesters' => $semesters->map(fn (Semester $semester) => [
                'id' => $semester->id,
                'label' => $semester->semester_name.' · '.$semester->academic_year,
            ])->all(),
            'counts' => [
                'nguoi-dung' => User::where('is_active', true)->count(),
                'ho-so' => Student::count(),
                'mon-hoc' => Course::count(),
                'dot-dang-ky' => $periods->count(),
            ],
            'registration' => ['gate_open' => $gateOpen, 'accepting' => $receiving],
            'activity' => $activities
                ->map(fn (AdminActivity $entry) => [
                    'id' => $entry->id,
                    'event' => $entry->event,
                    'label' => $entry->label(),
                    'category' => $entry->category(),
                    'subject' => $entry->subject,
                    'subject_id' => $entry->subject_id,
                    'admin_name' => $entry->admin_name,
                    'created_at' => $entry->created_at->toISOString(),
                    'display_time' => $entry->created_at->setTimezone('Asia/Ho_Chi_Minh')->format('d/m/Y · H:i'),
                ])->all(),
        ];
    }
}
