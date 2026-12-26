<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Services\LichHocService;
use App\Services\XepLichService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ThoiKhoaBieuController extends Controller
{
    use InteractsWithLecturerContext;

    public function index(Request $request, LichHocService $service): View|StreamedResponse
    {
        $header = $this->buildHeaderContext($this->resolveLecturer(), $request);
        if (! $request->has('semester_id') && $header['activeSemester']) {
            $request->merge(['semester_id' => $header['activeSemester']->id]);
        }
        $page = $service->calendar($request);
        if ($request->query('export') === 'csv') {
            return $service->export($page);
        }
        $header['activeSemester'] = $page['semester'];

        return view('giangvien.thoi-khoa-bieu', $page + $header);
    }

    public function requestChange(Request $request, XepLichService $service): RedirectResponse
    {
        $data = $request->validate([
            'session_id' => 'required|integer',
            'request_type' => 'required|in:pause,move,add',
            'reason' => 'required|string|max:500',
        ] + ($request->input('request_type') === 'pause' ? [] : XepLichService::SLOT_RULES), XepLichService::MESSAGES);
        $lecturer = $request->user()->lecturer;
        LichHocService::save(fn () => DB::transaction(function () use ($data, $service, $lecturer) {
            $session = DB::table('section_sessions')->where('id', $data['session_id'])->first();
            abort_unless($session, 404);
            $section = CourseSection::where('lecturer_id', $lecturer->id)->where('status', '<>', 'Đã hủy')
                ->lockForUpdate()->findOrFail($session->section_id);
            $type = $data['request_type'];
            $number = $type === 'add' ? null : $session->session_no;
            $requests = DB::table('schedule_change_requests')->where('section_id', $section->id)
                ->where('lecturer_id', $lecturer->id)->where('session_no', $number)->where('status', 'pending');
            if ($requests->exists()) {
                throw ValidationException::withMessages(['request_type' => 'Lớp đã có yêu cầu tương ứng đang chờ duyệt.']);
            }
            $values = [];
            if ($type !== 'pause') {
                $slot = $service->slot($data);
                if ($data['date'] < $section->semester->start_date->toDateString() || $data['date'] > $section->semester->end_date->toDateString()) {
                    throw ValidationException::withMessages(['date' => 'Ngày đề xuất phải nằm trong học kỳ.']);
                }
                $values = ['proposed_start' => $slot['starts_at'], 'proposed_end' => $slot['ends_at'], 'proposed_room' => $slot['room']];
            }
            DB::table('schedule_change_requests')->insert($values + [
                'section_id' => $section->id, 'session_no' => $number, 'lecturer_id' => $lecturer->id,
                'request_type' => $type, 'reason' => $data['reason'],
            ]);
        }));

        return back()->with('success', 'Đã gửi yêu cầu tới Phòng Đào tạo. Lịch chỉ thay đổi sau khi được duyệt.');
    }
}
