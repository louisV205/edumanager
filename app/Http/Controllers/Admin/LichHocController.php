<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSection;
use App\Models\Lecturer;
use App\Services\LichHocService;
use App\Services\XepLichService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LichHocController extends Controller
{
    public function index(Request $request, LichHocService $service): View
    {
        $page = $service->calendar($request);

        return view('admin.lich-hoc', $page + [
            'catalog' => 'lich-hoc',
            'lecturers' => Lecturer::orderBy('fullname')->get(),
        ]);
    }

    public function generate(Request $request, XepLichService $service): RedirectResponse
    {
        $data = $request->validate(XepLichService::PLAN_RULES + ['section_id' => 'required|integer|exists:course_sections,id'], XepLichService::MESSAGES);
        $section = LichHocService::save(fn () => DB::transaction(function () use ($request, $service, $data) {
            $section = CourseSection::lockForUpdate()->findOrFail($data['section_id']);
            $service->generate($section, $data, $request->user()->id);

            return $section;
        }));

        return to_route('admin.lichhoc', ['semester_id' => $section->semester_id, 'section_id' => $section->id, 'view' => 'term'])
            ->with('success', 'Đã xếp lịch học và lịch thi dự kiến cho lớp '.$section->section_code.'.');
    }

    public function store(Request $request, XepLichService $service): RedirectResponse
    {
        $data = $request->validate(XepLichService::SLOT_RULES + [
            'section_id' => 'required|integer|exists:course_sections,id', 'reason' => 'required|string|max:500',
        ], XepLichService::MESSAGES);
        $section = LichHocService::save(fn () => DB::transaction(function () use ($data, $service, $request) {
            $section = CourseSection::lockForUpdate()->findOrFail($data['section_id']);
            if (! DB::table('section_sessions')->where('section_id', $section->id)->exists()) {
                throw ValidationException::withMessages(['section_id' => 'Hãy xếp lịch học kỳ cho lớp trước khi thêm buổi.']);
            }
            $section->increment('session_count');
            DB::table('section_sessions')->insert($service->slot($data) + [
                'section_id' => $section->id, 'session_no' => $section->session_count, 'reason' => $data['reason'],
                'updated_by' => $request->user()->id, 'is_provisional' => false,
            ]);

            return $section;
        }));

        return to_route('admin.lichhoc', ['semester_id' => $section->semester_id, 'week' => $data['date'], 'section_id' => $section->id])
            ->with('success', 'Đã thêm buổi học cho lớp '.$section->section_code.'.');
    }

    public function update(Request $request, int $session, XepLichService $service): RedirectResponse
    {
        $data = $request->validate(XepLichService::SLOT_RULES + [
            'status' => 'required|in:scheduled,paused,cancelled',
            'reason' => 'nullable|required_unless:status,scheduled|string|max:500',
            'is_provisional' => 'required|boolean',
        ], XepLichService::MESSAGES);
        LichHocService::save(fn () => DB::transaction(function () use ($session, $request, $data, $service) {
            $row = DB::table('section_sessions')->where('id', $session)->lockForUpdate()->first();
            abort_unless($row, 404);
            $values = $service->slot($data);
            if ($row->status !== $data['status'] || substr($row->starts_at, 0, 16) !== $values['starts_at']
                || substr($row->ends_at, 0, 16) !== $values['ends_at'] || $row->room !== $data['room']) {
                if (empty($data['reason'])) {
                    throw ValidationException::withMessages(['reason' => 'Vui lòng ghi lý do điều chỉnh buổi học hoặc thi.']);
                }
                $values['request_id'] = null;
                $values['reason'] = $data['reason'];
            }
            DB::table('section_sessions')->where('id', $session)->update($values + [
                'status' => $data['status'], 'is_provisional' => $data['is_provisional'], 'updated_by' => $request->user()->id,
            ]);
        }));

        return back()->with('success', 'Đã cập nhật lịch cho giảng viên và sinh viên của lớp.');
    }

    public function holiday(Request $request): RedirectResponse
    {
        $data = $request->validate(['date' => 'required|date_format:Y-m-d', 'reason' => 'required|string|max:255']);
        LichHocService::save(fn () => DB::statement('CALL edu_close_day(?, ?, ?)', [$data['date'], $data['reason'], $request->user()->id]));

        return back()->with('success', 'Đã tạm ngưng các buổi học và thi trong ngày nghỉ toàn trường.');
    }

    public function review(Request $request, int $change): RedirectResponse
    {
        $request->validate(['accept' => 'required|boolean']);
        LichHocService::save(fn () => DB::statement('CALL edu_review_schedule(?, ?, ?)', [$change, $request->boolean('accept'), $request->user()->id]));

        return back()->with('success', $request->boolean('accept') ? 'Đã duyệt yêu cầu và cập nhật lịch.' : 'Đã từ chối yêu cầu thay đổi lịch.');
    }
}
