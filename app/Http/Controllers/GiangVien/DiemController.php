<?php

namespace App\Http\Controllers\GiangVien;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GiangVien\Concerns\InteractsWithLecturerContext;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Http\Request;

class DiemController extends Controller
{
    use InteractsWithLecturerContext;

    /**
     * Hiển thị bảng nhập điểm thành phần từ MySQL
     */
    public function index(Request $request)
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
            'name' => $s->section_code . ' · ' . ($s->course->course_name ?? 'Môn học'),
            'course' => $s->course->course_name ?? 'Môn học',
            'room' => $s->schedules->first()->room ?? 'Chưa xếp phòng',
            'count' => $s->current_enrollment,
        ])->all();

        $requestedCode = $request->query('section');
        $foundSection = $requestedCode
            ? ($mySections->firstWhere('section_code', $requestedCode) ?? $mySections->first())
            : $mySections->first();

        $selectedCode = $foundSection?->section_code ?? '';
        $currentClass = [
            'id' => $foundSection?->id ?? 0,
            'code' => $selectedCode,
            'name' => $foundSection ? ($foundSection->section_code . ' · ' . ($foundSection->course->course_name ?? 'Môn học')) : 'Chưa có lớp học phần',
            'course' => $foundSection?->course?->course_name ?? 'Chưa có lớp',
            'room' => $foundSection?->schedules->first()?->room ?? '—',
            'count' => $foundSection?->current_enrollment ?? 0,
            'is_locked' => $foundSection?->grade_status === 'Đã khóa',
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
                if (!$sv) {
                    continue;
                }

                $g = $dbGrades->get($sv->id);
                if ($g && $g->updated_at && (!$latestUpdatedAt || $g->updated_at->greaterThan($latestUpdatedAt))) {
                    $latestUpdatedAt = $g->updated_at;
                }

                $att = $g && $g->attendance_score !== null ? (string) (float) $g->attendance_score : '';
                $mid = $g && $g->midterm_score !== null ? (string) (float) $g->midterm_score : '';
                $fin = $g && $g->final_exam_score !== null ? (string) (float) $g->final_exam_score : '';

                $hasAll = ($att !== '' && $mid !== '' && $fin !== '');
                $hasNone = ($att === '' && $mid === '' && $fin === '');

                if ($hasAll) {
                    $countGraded++;
                    $status = 'saved';
                    $statusText = $g->is_locked ? '🔒 Đã khóa' : '✓ Đã lưu';
                    $statusTime = $g->updated_at ? $g->updated_at->format('d/m/Y · H:i') : '';
                } elseif (!$hasNone) {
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
                    'is_locked' => (bool) ($g?->is_locked ?? false),
                    'status' => $status,
                    'status_text' => $statusText,
                    'status_time' => $statusTime,
                ];
            }
        }

        $gradedStudents = $countGraded . ' / ' . $totalStudents;
        $missingStudents = $countMissing;
        $gradeScale = '0–10';
        $lastSavedText = $latestUpdatedAt ? $latestUpdatedAt->format('d/m/Y · H:i') : 'Chưa lưu lần nào';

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

        return view('giangvien.nhap-diem', array_merge($header, compact(
            'classList',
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

    /**
     * Xác thực quyền sở hữu, tính điểm tổng kết theo quy chế (10%-30%-60%) và lưu vào MySQL
     */
    public function store(Request $request)
    {
        $lecturer = $this->resolveLecturer();

        $validated = $request->validate([
            'section_code' => 'required|string',
            'grades' => 'nullable|array',
            'grades.*.attendance' => 'nullable|numeric|min:0|max:10',
            'grades.*.midterm' => 'nullable|numeric|min:0|max:10',
            'grades.*.final_exam' => 'nullable|numeric|min:0|max:10',
        ], [
            'grades.*.attendance.numeric' => 'Điểm chuyên cần phải là số từ 0 đến 10.',
            'grades.*.attendance.min' => 'Điểm chuyên cần không được nhỏ hơn 0.',
            'grades.*.attendance.max' => 'Điểm chuyên cần không được lớn hơn 10.',
            'grades.*.midterm.numeric' => 'Điểm giữa kỳ phải là số từ 0 đến 10.',
            'grades.*.midterm.min' => 'Điểm giữa kỳ không được nhỏ hơn 0.',
            'grades.*.midterm.max' => 'Điểm giữa kỳ không được lớn hơn 10.',
            'grades.*.final_exam.numeric' => 'Điểm cuối kỳ phải là số từ 0 đến 10.',
            'grades.*.final_exam.min' => 'Điểm cuối kỳ không được nhỏ hơn 0.',
            'grades.*.final_exam.max' => 'Điểm cuối kỳ không được lớn hơn 10.',
        ]);

        $sectionCode = $validated['section_code'];
        $section = CourseSection::where('section_code', $sectionCode)->firstOrFail();

        // Kiểm tra nghiệp vụ: Giảng viên chỉ được nhập điểm cho lớp mình phụ trách
        abort_unless(
            (int) $section->lecturer_id === (int) $lecturer->id,
            403,
            'Bạn không có quyền nhập điểm cho lớp học phần này.'
        );

        // Kiểm tra nghiệp vụ: Sổ điểm đã bị khóa không cho sửa
        if ($section->grade_status === 'Đã khóa') {
            return redirect()->route('giangvien.nhapdiem', ['section' => $sectionCode])
                ->withErrors(['grades' => "Bảng điểm lớp {$sectionCode} đã bị khóa, không thể chỉnh sửa."]);
        }

        // Chỉ lưu điểm cho những sinh viên thực sự đang theo học lớp này
        $enrolledIds = Enrollment::where('section_id', $section->id)
            ->where('status', 'Đã đăng ký')
            ->pluck('student_id')
            ->all();

        $gradesInput = $validated['grades'] ?? [];
        $savedCount = 0;

        foreach ($gradesInput as $studentId => $row) {
            $studentId = (int) $studentId;
            if (!in_array($studentId, $enrolledIds, true)) {
                continue;
            }

            $existing = Grade::where('student_id', $studentId)
                ->where('section_id', $section->id)
                ->first();

            if ($existing && $existing->is_locked) {
                continue;
            }

            $att = isset($row['attendance']) && $row['attendance'] !== '' ? round((float) $row['attendance'], 2) : null;
            $mid = isset($row['midterm']) && $row['midterm'] !== '' ? round((float) $row['midterm'], 2) : null;
            $fin = isset($row['final_exam']) && $row['final_exam'] !== '' ? round((float) $row['final_exam'], 2) : null;

            if ($att === null && $mid === null && $fin === null && !$existing) {
                continue;
            }

            $finalScore = null;
            $gpaScore = null;
            $letter = null;
            $status = 'Chưa công bố';

            if ($att !== null && $mid !== null && $fin !== null) {
                $finalScore = round(($att * 0.1) + ($mid * 0.3) + ($fin * 0.6), 2);
                [$gpaScore, $letter] = $this->convertScoreToGpaAndLetter($finalScore);
                $status = ($finalScore >= 4.0 && $fin >= 4.0) ? 'Đạt' : 'Học lại';
            }

            Grade::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'section_id' => $section->id,
                ],
                [
                    'attendance_score' => $att,
                    'midterm_score' => $mid,
                    'final_exam_score' => $fin,
                    'final_score' => $finalScore,
                    'gpa_score' => $gpaScore,
                    'letter_grade' => $letter,
                    'status' => $status,
                    'entered_by_lecturer_id' => $lecturer->id,
                ]
            );
            $savedCount++;
        }

        // Cập nhật tự động trạng thái sổ điểm của lớp học phần
        $totalEnrolled = count($enrolledIds);
        $completedCount = Grade::where('section_id', $section->id)
            ->whereIn('student_id', $enrolledIds)
            ->whereNotNull('attendance_score')
            ->whereNotNull('midterm_score')
            ->whereNotNull('final_exam_score')
            ->count();

        $anyEnteredCount = Grade::where('section_id', $section->id)
            ->whereIn('student_id', $enrolledIds)
            ->where(function ($q) {
                $q->whereNotNull('attendance_score')
                    ->orWhereNotNull('midterm_score')
                    ->orWhereNotNull('final_exam_score');
            })
            ->count();

        if ($totalEnrolled > 0 && $completedCount >= $totalEnrolled) {
            $section->grade_status = 'Đã hoàn tất';
        } elseif ($anyEnteredCount > 0) {
            $section->grade_status = 'Đang nhập';
        } else {
            $section->grade_status = 'Chưa nhập';
        }
        $section->save();

        return redirect()->route('giangvien.nhapdiem', ['section' => $sectionCode])
            ->with('success', "Đã lưu thành công bảng điểm lớp {$sectionCode} ({$savedCount} sinh viên) vào cơ sở dữ liệu.");
    }

    /**
     * Quy đổi điểm hệ 10 sang thang điểm 4 và điểm chữ theo quy chế tín chỉ
     */
    protected function convertScoreToGpaAndLetter(float $score): array
    {
        if ($score >= 8.5) return [4.0, 'A'];
        if ($score >= 8.0) return [3.5, 'B+'];
        if ($score >= 7.0) return [3.0, 'B'];
        if ($score >= 6.5) return [2.5, 'C+'];
        if ($score >= 5.5) return [2.0, 'C'];
        if ($score >= 5.0) return [1.5, 'D+'];
        if ($score >= 4.0) return [1.0, 'D'];

        return [0.0, 'F'];
    }
}
