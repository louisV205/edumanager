<?php

namespace App\Services;

use App\Models\CourseSection;
use App\Models\Grade;
use App\Models\Lecturer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradebookService
{
    public function save(Lecturer $lecturer, string $code, array $rows, string $action): void
    {
        $incompleteForFinish = false;

        DB::transaction(function () use ($lecturer, $code, $rows, $action, &$incompleteForFinish) {
            $section = CourseSection::where('section_code', $code)->lockForUpdate()->firstOrFail();
            abort_unless($section->lecturer_id === $lecturer->id, 403);
            if ($section->gradesLocked()) {
                throw ValidationException::withMessages(['grades' => 'Bảng điểm đã khóa hoặc đã công bố.']);
            }

            $ids = $section->enrollments()->registered()->pluck('student_id');
            $grades = $section->grades()->whereIn('student_id', $ids)->get()->keyBy('student_id');
            if ($ids->isEmpty() || array_diff(array_keys($rows), $ids->all())) {
                throw ValidationException::withMessages(['grades' => 'Danh sách lớp đã thay đổi. Vui lòng tải lại.']);
            }

            if ($action === 'publish' && $rows) {
                throw ValidationException::withMessages(['grades' => 'Hãy lưu thay đổi trước khi công bố.']);
            }

            $updates = [];
            foreach ($rows as $id => $row) {
                $existing = $grades->get($id);
                if ($existing?->is_locked) {
                    throw ValidationException::withMessages(['grades' => 'Có dòng điểm đã khóa. Hãy tải lại bảng điểm.']);
                }

                $values = $this->scores($row);
                if (! $existing && $values['attendance_score'] === null && $values['midterm_score'] === null && $values['final_exam_score'] === null) {
                    continue;
                }
                $updates[] = $values + [
                    'student_id' => $id,
                    'section_id' => $section->id,
                    'entered_by_lecturer_id' => $lecturer->id,
                ];
            }
            if ($updates) {
                Grade::upsert($updates, ['student_id', 'section_id']);
            }

            $activeGrades = $section->grades()->whereIn('student_id', $ids);
            $complete = (clone $activeGrades)->complete()->count();
            if ($action !== 'draft' && $complete !== $ids->count()) {
                $section->grade_status = $activeGrades->exists() ? 'Đang nhập' : 'Chưa nhập';
                $section->save();
                $incompleteForFinish = true;
                return;
            }

            if ($action === 'publish') {
                if ($section->grade_status !== 'Đã hoàn tất') {
                    throw ValidationException::withMessages(['grades' => 'Hãy hoàn tất và kiểm tra bảng điểm trước khi công bố.']);
                }
                $activeGrades->update(['is_locked' => true]);
                $section->grade_status = CourseSection::GRADES_PUBLISHED;
            } elseif ($action === 'finish') {
                $section->grade_status = 'Đã hoàn tất';
            } else {
                $section->grade_status = $activeGrades->exists() ? 'Đang nhập' : 'Chưa nhập';
            }
            $section->save();
        });

        if ($incompleteForFinish) {
            throw ValidationException::withMessages(['grades' => 'Đã lưu tạm điểm vừa nhập, nhưng chưa đủ điểm của cả lớp để hoàn tất. Hãy nhập đủ điểm tất cả sinh viên hoặc dùng Lưu nháp.']);
        }
    }

    private function scores(array $row): array
    {
        $scores = [
            'attendance_score' => $row['attendance'] ?? null,
            'midterm_score' => $row['midterm'] ?? null,
            'final_exam_score' => $row['final_exam'] ?? null,
        ];
        if (in_array(null, $scores, true)) {
            return $scores + ['final_score' => null, 'gpa_score' => null, 'letter_grade' => null, 'status' => 'Chưa công bố'];
        }

        $total = round($scores['attendance_score'] * 0.1 + $scores['midterm_score'] * 0.3 + $scores['final_exam_score'] * 0.6, 2);
        $passed = Grade::isPassing($total, $scores['final_exam_score']);
        [$gpa, $letter] = match (true) {
            ! $passed => [0, 'F'],
            $total >= 8.5 => [4, 'A'],
            $total >= 8 => [3.5, 'B+'],
            $total >= 7 => [3, 'B'],
            $total >= 6.5 => [2.5, 'C+'],
            $total >= 5.5 => [2, 'C'],
            $total >= 5 => [1.5, 'D+'],
            default => [1, 'D'],
        };

        return $scores + [
            'final_score' => $total, 'gpa_score' => $gpa, 'letter_grade' => $letter,
            'status' => $passed ? 'Đạt' : 'Học lại',
        ];
    }
}
