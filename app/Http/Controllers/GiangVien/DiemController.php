<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Services\CsvDownload;
use App\Services\GradebookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PDOException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DiemController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị bảng nhập điểm thành phần từ MySQL
     */
    public function index(Request $request): View|RedirectResponse|StreamedResponse
    {
        $lecturer = $this->resolveLecturer();
        $header = $this->buildHeaderContext($lecturer, $request);
        $activeSemester = $header['activeSemester'];

        $sectionsQuery = CourseSection::with(['course', 'schedules'])
            ->where('lecturer_id', $lecturer->id);

        if ($activeSemester) {
            $sectionsQuery->where('semester_id', $activeSemester->id);
        }

        $mySections = $sectionsQuery->orderBy('section_code')->get();

        $classList = $mySections->map(fn ($s) => [
            'id' => $s->id,
            'code' => $s->section_code,
            'name' => $s->section_code.' · '.($s->course->course_name ?? 'Môn học'),
            'course' => $s->course->course_name ?? 'Môn học',
            'room' => $s->schedules->first()->room ?? 'Chưa xếp phòng',
            'count' => $s->current_enrollment,
        ])->all();

        $requestedCode = $request->query('section');
        $foundSection = $requestedCode
            ? $mySections->firstWhere('section_code', $requestedCode)
            : $mySections->first();

        if ($requestedCode && ! $foundSection) {
            if ($request->filled('semester_id')) {
                $foundSection = $mySections->first();
            } else {
                return redirect()->route('giangvien.lophocphan')->withErrors(['section' => 'Lớp không thuộc học kỳ hoặc phân công hiện tại.']);
            }
        }

        $selectedCode = $foundSection?->section_code ?? '';
        $currentClass = [
            'id' => $foundSection?->id ?? 0,
            'code' => $selectedCode,
            'name' => $foundSection ? ($foundSection->section_code.' · '.($foundSection->course->course_name ?? 'Môn học')) : 'Chưa có lớp học phần',
            'course' => $foundSection?->course?->course_name ?? 'Chưa có lớp',
            'room' => $foundSection?->schedules->first()?->room ?? '—',
            'count' => $foundSection?->current_enrollment ?? 0,
            'is_locked' => ! $foundSection || $foundSection->gradesLocked() || $lecturer->status !== 'Đang công tác',
            'status' => $foundSection?->grade_status,
        ];

        $students = [];
        $totalStudents = 0;
        $countGraded = 0;
        $countMissing = 0;
        $latestUpdatedAt = null;

        if ($foundSection) {
            $enrollments = Enrollment::with('student')
                ->where('section_id', $foundSection->id)
                ->where('status', 'Đã đăng ký')
                ->orderBy('id')
                ->get();

            $dbGrades = Grade::where('section_id', $foundSection->id)
                ->get()
                ->keyBy('student_id');

            $totalStudents = $enrollments->count();
            $currentClass['count'] = $totalStudents;

            foreach ($enrollments as $idx => $enr) {
                $sv = $enr->student;
                if (! $sv) {
                    continue;
                }

                $g = $dbGrades->get($sv->id);
                if ($g && $g->updated_at && (! $latestUpdatedAt || $g->updated_at->greaterThan($latestUpdatedAt))) {
                    $latestUpdatedAt = $g->updated_at;
                }

                $att = $g && $g->attendance_score !== null ? (string) (float) $g->attendance_score : '';
                $mid = $g && $g->midterm_score !== null ? (string) (float) $g->midterm_score : '';
                $fin = $g && $g->final_exam_score !== null ? (string) (float) $g->final_exam_score : '';

                $hasAll = $att !== '' && $mid !== '' && $fin !== '' && $g->final_score !== null;
                $hasNone = ($att === '' && $mid === '' && $fin === '');

                if ($hasAll) {
                    $countGraded++;
                    $status = 'saved';
                    $statusText = $g->is_locked ? '🔒 Đã khóa' : '✓ Đã lưu';
                    $statusTime = $g->updated_at ? $g->updated_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y · H:i') : '';
                } elseif (! $hasNone) {
                    $countMissing++;
                    $status = 'missing';
                    $statusText = 'Chưa đủ điểm';
                    $statusTime = '';
                } else {
                    $countMissing++;
                    $status = 'pending';
                    $statusText = 'Còn thiếu điểm';
                    $statusTime = '';
                }

                $students[] = [
                    'id' => $sv->id,
                    'stt' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'student_code' => $sv->student_code,
                    'student_name' => $sv->fullname,
                    'attendance' => $att,
                    'midterm' => $mid,
                    'final_exam' => $fin,
                    'final_score' => $g && $g->final_score !== null ? number_format((float) $g->final_score, 2) : '—',
                    'letter_grade' => $g?->letter_grade ?? '—',
                    'result_text' => ($g && $g->final_score !== null) ? ($g->passed() ? 'Đạt' : 'Không đạt') : 'Chưa đủ điểm',
                    'is_locked' => (bool) ($g?->is_locked ?? false),
                    'status' => $status,
                    'status_text' => $statusText,
                    'status_time' => $statusTime,
                ];
            }
        }

        $gradedStudents = $countGraded.' / '.$totalStudents;
        $missingStudents = $countMissing;
        $gradeScale = '0–10';
        $lastSavedText = $latestUpdatedAt ? $latestUpdatedAt->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y · H:i') : 'Chưa lưu lần nào';

        // Lọc theo từ khóa
        $keyword = trim((string) $request->query('keyword', ''));
        if ($keyword !== '') {
            $students = array_values(array_filter($students, function ($s) use ($keyword) {
                return mb_stripos($s['student_code'], $keyword) !== false
                    || mb_stripos($s['student_name'], $keyword) !== false;
            }));
        }

        // Lọc theo trạng thái
        $statusFilter = trim((string) $request->query('status_filter', 'Tất cả sinh viên'));
        if ($statusFilter === 'Còn thiếu điểm') {
            $students = array_values(array_filter($students, fn ($s) => $s['status'] !== 'saved'));
        } elseif ($statusFilter === 'Đã có điểm thành phần') {
            $students = array_values(array_filter($students, fn ($s) => $s['status'] === 'saved'));
        }

        if ($request->query('export') === 'csv' && $foundSection) {
            $filename = 'bang-diem-'.strtolower($selectedCode).'.csv';

            return CsvDownload::make($filename, [
                'STT', 'Mã sinh viên', 'Họ và tên', 'Mã lớp', 'Học phần',
                'Chuyên cần', 'Giữa kỳ', 'Cuối kỳ', 'Tổng kết (Hệ 10)',
                'Điểm chữ', 'Kết quả', 'Trạng thái bảng điểm',
            ], array_map(fn (array $s) => [
                $s['stt'],
                $s['student_code'],
                $s['student_name'],
                $selectedCode,
                $currentClass['course'],
                $s['attendance'],
                $s['midterm'],
                $s['final_exam'],
                $s['final_score'] === '—' ? '' : $s['final_score'],
                $s['letter_grade'] === '—' ? '' : $s['letter_grade'],
                $s['result_text'],
                $currentClass['status'] ?? 'Chưa nhập',
            ], $students));
        }

        $page = max(1, $request->integer('page', 1));
        $students = new LengthAwarePaginator(
            array_slice($students, ($page - 1) * 10, 10), count($students), 10, $page,
            ['path' => $request->url(), 'query' => $request->except('page')]
        );

        $returnNote = $foundSection?->grade_status === CourseSection::RETURNED
            ? DB::table('admin_activities')->where('event', 'admin.grades.reject')->where('subject_id', $foundSection->id)->latest('id')->value('subject')
            : null;
        $versions = DB::table('grade_versions')->where('lecturer_id', $lecturer->id)->where('section_id', $foundSection?->id)
            ->when($request->boolean('drafts'), fn ($q) => $q->where('action', 'draft'))
            ->latest('id')->paginate(8, ['id', 'created_at', 'action'], 'history')->withQueryString();

        return view('giangvien.nhap-diem', array_merge($header, compact(
            'returnNote', 'versions', 'classList',
            'selectedCode',
            'currentClass',
            'totalStudents',
            'gradedStudents',
            'missingStudents',
            'gradeScale',
            'students',
            'lastSavedText',
            'keyword',
            'statusFilter'
        )));
    }

    public function restore(Request $request, int $version, GradebookService $gradebook): RedirectResponse
    {
        try {
            $code = $gradebook->restore($this->resolveLecturer(), $version);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'grades', 'Không thể khôi phục bản nháp.');
        }

        return redirect()->route('giangvien.nhapdiem', ['section' => $code])->with('success', 'Đã khôi phục bản nháp. Điểm chưa được công bố.');
    }

    public function store(Request $request, GradebookService $gradebook): RedirectResponse
    {
        $score = ['nullable', 'numeric', 'between:0,10', 'decimal:0,2'];
        $data = $request->validate([
            'section_code' => ['required', 'string'],
            'action' => ['sometimes', 'in:draft,finish,submit'],
            'grades' => ['sometimes', 'array'],
            'grades.*' => ['array:attendance,midterm,final_exam'],
            'grades.*.attendance' => $score,
            'grades.*.midterm' => $score,
            'grades.*.final_exam' => $score,
        ], ['grades.*.*.*' => 'Điểm phải từ 0 đến 10, tối đa hai chữ số thập phân.']);

        $action = $data['action'] ?? 'draft';
        try {
            $gradebook->save($this->resolveLecturer(), $data['section_code'], $data['grades'] ?? [], $action);
        } catch (PDOException $error) {
            $this->writeFailed($error, 'grades', $action === 'submit' ? 'Không thể gửi duyệt.' : 'Không thể lưu bảng điểm.');
        }
        $message = match ($action) {
            'submit' => 'Đã gửi duyệt điểm lớp ',
            'finish' => 'Đã hoàn tất. Kiểm tra lại trước khi gửi duyệt điểm lớp ',
            default => 'Đã lưu nháp lớp ',
        };

        return redirect()->route('giangvien.nhapdiem', ['section' => $data['section_code']])
            ->with('success', $message.$data['section_code']);
    }
}
