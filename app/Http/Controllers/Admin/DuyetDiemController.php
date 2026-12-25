<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSection;
use App\Services\GradebookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PDOException;

class DuyetDiemController extends Controller
{
    public function index(Request $request): View
    {
        $sections = CourseSection::with(['course', 'lecturer', 'semester'])
            ->whereIn('grade_status', [CourseSection::PENDING, CourseSection::APPROVED])
            ->orderBy('section_code')->get();
        $selected = $request->filled('section') ? $sections->firstWhere('id', $request->integer('section')) : $sections->first();
        $version = $selected ? DB::table('grade_versions')->where('section_id', $selected->id)->max('id') : null;
        $grades = $selected ? $selected->grades()->with('student')
            ->whereIn('student_id', $selected->enrollments()->registered()->select('student_id'))->get() : collect();

        return view('admin.duyet-diem', compact('sections', 'selected', 'grades', 'version'));
    }

    public function store(Request $request, int $section, GradebookService $gradebook): RedirectResponse
    {
        $data = $request->validate([
            'version' => 'required|integer',
            'action' => 'required|in:approve,reject,publish',
            'reason' => 'required_if:action,reject|nullable|string|max:240',
        ], ['reason.required_if' => 'Vui lòng nhập lý do trả lại bảng điểm.']);
        try {
            $gradebook->review($request->user(), $section, (int) $data['version'], $data['action'], $data['reason'] ?? null);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'grades', $data['action'] === 'publish' ? 'Không thể công bố điểm.' : 'Không thể lưu kết quả duyệt.');
        }

        return redirect()->route('admin.grades', $data['action'] === 'approve' ? ['section' => $section] : [])
            ->with('success', match ($data['action']) {
                'approve' => 'Đã duyệt. Điểm chưa hiển thị cho sinh viên.',
                'reject' => 'Đã trả bảng điểm cho giảng viên.',
                'publish' => 'Đã công bố và khóa bảng điểm.',
            });
    }
}
