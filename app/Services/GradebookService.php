<?php

namespace App\Services;

use App\Models\AdminActivity;
use App\Models\CourseSection;
use App\Models\Grade;
use App\Models\Lecturer;
use App\Models\User;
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
                throw ValidationException::withMessages(['grades' => 'Bảng điểm đã gửi duyệt hoặc đã khóa.']);
            }

            $ids = $section->enrollments()->registered()->pluck('student_id');
            $grades = $section->grades()->whereIn('student_id', $ids)->get()->keyBy('student_id');
            if ($ids->isEmpty() || array_diff(array_keys($rows), $ids->all())) {
                throw ValidationException::withMessages(['grades' => 'Danh sách lớp đã thay đổi. Vui lòng tải lại.']);
            }

            if ($action === 'submit' && $rows) {
                throw ValidationException::withMessages(['grades' => 'Hãy lưu thay đổi trước khi gửi duyệt.']);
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
                if ($action === 'submit' || ! $updates) {
                    throw ValidationException::withMessages(['grades' => 'Chưa đủ điểm của cả lớp. Hãy nhập đủ điểm trước khi hoàn tất.']);
                }
                $incompleteForFinish = true;
                $action = 'draft';
            }

            if ($action === 'submit') {
                if ($section->grade_status !== 'Đã hoàn tất') {
                    throw ValidationException::withMessages(['grades' => 'Hãy hoàn tất và kiểm tra bảng điểm trước khi gửi duyệt.']);
                }
                $section->grade_status = CourseSection::PENDING;
            } elseif ($action === 'finish') {
                $section->grade_status = 'Đã hoàn tất';
            } else {
                $section->grade_status = $activeGrades->exists() ? 'Đang nhập' : 'Chưa nhập';
            }
            $section->save();
            $saved = $activeGrades->get()->keyBy('student_id');
            $snapshot = $ids->mapWithKeys(fn ($id) => [$id => [
                'attendance' => $saved->get($id)?->attendance_score,
                'midterm' => $saved->get($id)?->midterm_score,
                'final_exam' => $saved->get($id)?->final_exam_score,
            ]]);
            DB::table('grade_versions')->insert([
                'section_id' => $section->id, 'lecturer_id' => $lecturer->id, 'action' => $action,
                'scores' => $snapshot->toJson(JSON_THROW_ON_ERROR), 'created_at' => now(),
            ]);
        });

        if ($incompleteForFinish) {
            throw ValidationException::withMessages(['grades' => 'Đã lưu tạm điểm vừa nhập, nhưng chưa đủ điểm của cả lớp để hoàn tất. Hãy nhập đủ điểm tất cả sinh viên hoặc dùng Lưu nháp.']);
        }
    }

    public function review(User $admin, int $sectionId, int $version, string $action, ?string $reason): void
    {
        DB::transaction(function () use ($admin, $sectionId, $version, $action, $reason): void {
            $section = CourseSection::lockForUpdate()->findOrFail($sectionId);
            $latest = DB::table('grade_versions')->where('section_id', $sectionId)->latest('id')->first();
            $expected = $action === 'publish' ? CourseSection::APPROVED : CourseSection::PENDING;
            if ($section->grade_status !== $expected || $latest?->id !== $version || $latest->lecturer_id !== $section->lecturer_id) {
                throw ValidationException::withMessages(['grades' => 'Bảng điểm đã thay đổi. Vui lòng tải lại.']);
            }

            $ids = $section->enrollments()->registered()->pluck('student_id');
            $grades = $section->grades()->whereIn('student_id', $ids);
            if ($action !== 'reject' && ($ids->isEmpty() || (clone $grades)->complete()->count() !== $ids->count())) {
                throw ValidationException::withMessages(['grades' => 'Chưa đủ điểm của cả lớp.']);
            }
            $section->grade_status = match ($action) {
                'approve' => CourseSection::APPROVED,
                'reject' => CourseSection::RETURNED,
                'publish' => CourseSection::GRADES_PUBLISHED,
            };
            if ($action === 'publish') {
                $grades->update(['is_locked' => true]);
            }
            $section->save();
            DB::table('grade_versions')->insert([
                'section_id' => $sectionId, 'lecturer_id' => $section->lecturer_id,
                'action' => $action, 'scores' => $latest->scores, 'created_at' => now(),
            ]);
            AdminActivity::create([
                'admin_id' => $admin->id, 'admin_name' => $admin->name,
                'event' => 'admin.grades.'.$action, 'subject_id' => $sectionId,
                'subject' => $section->section_code.' #'.$version.($action === 'reject' ? ' — '.$reason : ''),
            ]);
        }, 3);
    }

    public function restore(Lecturer $lecturer, int $version): string
    {
        return DB::transaction(function () use ($lecturer, $version) {
            $item = DB::table('grade_versions')->where('lecturer_id', $lecturer->id)->where('action', 'draft')->find($version);
            abort_unless($item, 404);
            $section = CourseSection::where('lecturer_id', $lecturer->id)->lockForUpdate()->findOrFail($item->section_id);
            $scores = json_decode($item->scores, true, flags: JSON_THROW_ON_ERROR);
            if (count($scores) !== $section->enrollments()->registered()->count()) {
                throw ValidationException::withMessages(['grades' => 'Danh sách lớp đã thay đổi. Không thể khôi phục bản nháp này.']);
            }
            $this->save($lecturer, $section->section_code, $scores, 'draft');

            return $section->section_code;
        });
    }

    public function scores(array $row): array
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
        [$gpa, $letter] = Grade::conversion($total, $scores['final_exam_score']);

        return $scores + [
            'final_score' => $total, 'gpa_score' => $gpa, 'letter_grade' => $letter,
            'status' => $passed ? 'Đạt' : 'Học lại',
        ];
    }
}
