<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\RegistrationPeriod;
use App\Models\SectionSchedule;
use App\Models\Semester;
use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DangKyHocPhanService
{
    public function dangKy(Student $student, int $sectionId): void
    {
        DB::transaction(function () use ($student, $sectionId) {
            $section = $this->khoaSinhVienVaLop($student, $sectionId);
            $period = $this->dotDangMo($section);

            if ($section->status !== 'Đang mở') {
                throw ValidationException::withMessages(['hoc_phan' => 'Lớp học phần này chưa mở đăng ký.']);
            }

            $course = $section->course()->sharedLock()->firstOrFail();
            if ($course->status !== Course::ACTIVE) {
                throw ValidationException::withMessages(['hoc_phan' => 'Môn học này đã ngừng sử dụng.']);
            }

            $enrollment = $student->enrollments()->firstOrNew(['section_id' => $section->id]);
            if ($enrollment->status === Enrollment::REGISTERED) {
                throw ValidationException::withMessages(['hoc_phan' => 'Bạn đã đăng ký lớp học phần này.']);
            }

            if ($section->rosterClosed() || $section->grades()->where('student_id', $student->id)->exists()) {
                throw ValidationException::withMessages(['hoc_phan' => 'Lớp đã chốt danh sách hoặc bạn đã có điểm.']);
            }

            $occupied = $section->enrollments()->registered()->count();
            if ($occupied >= $section->capacity) {
                throw ValidationException::withMessages(['hoc_phan' => 'Lớp học phần đã đủ sĩ số.']);
            }

            $classes = $student->sections()
                ->wherePivot('status', Enrollment::REGISTERED)
                ->where('course_sections.semester_id', $section->semester_id)
                ->with(['course', 'schedules'])->get();

            if ($classes->contains('course_id', $section->course_id)) {
                throw ValidationException::withMessages(['hoc_phan' => 'Bạn đã đăng ký một lớp khác của môn này.']);
            }

            $credits = $classes->sum(fn (CourseSection $registered) => $registered->course->credits);
            if ($period->max_credits > 0 && $credits + $course->credits > $period->max_credits) {
                throw ValidationException::withMessages(['hoc_phan' => "Đăng ký sẽ vượt quá {$period->max_credits} tín chỉ."]);
            }

            $this->kiemTraTienQuyet($student, $section);
            $this->kiemTraTrungLich($classes, $section);

            $enrollment->fill([
                'registration_period_id' => $period->id,
                'status' => Enrollment::REGISTERED,
                'registered_at' => now(),
                'canceled_at' => null,
            ])->save();
            $section->update(['current_enrollment' => $occupied + 1]);
        }, 3);
    }

    public function huyDangKy(Student $student, int $sectionId): void
    {
        DB::transaction(function () use ($student, $sectionId) {
            $section = $this->khoaSinhVienVaLop($student, $sectionId);
            $this->dotDangMo($section);

            $enrollment = $student->enrollments()->registered()->where('section_id', $section->id)->first();
            if (! $enrollment) {
                throw ValidationException::withMessages(['hoc_phan' => 'Bạn chưa đăng ký lớp học phần này.']);
            }

            if ($section->rosterClosed() || $section->grades()->where('student_id', $student->id)->exists()) {
                throw ValidationException::withMessages(['hoc_phan' => 'Không thể hủy lớp đã chốt danh sách hoặc đã có điểm.']);
            }
            $enrollment->update(['status' => Enrollment::CANCELED, 'canceled_at' => now()]);
            $section->update(['current_enrollment' => $section->enrollments()->registered()->count()]);
        }, 3);
    }

    private function khoaSinhVienVaLop(Student $student, int $sectionId): CourseSection
    {
        // Trên SQLite/PHP 8.3, câu ghi đầu tiên giữ khóa ghi trước khi đọc sĩ số.
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::table('students')->where('id', $student->id)->update(['id' => DB::raw('id')]);
        }

        $student = Student::whereKey($student->id)->lockForUpdate()->firstOrFail();
        if (! $student->canEnroll()) {
            throw ValidationException::withMessages(['hoc_phan' => 'Tình trạng học vụ hiện tại chỉ cho phép xem.']);
        }

        Semester::whereHas('sections', fn ($q) => $q->whereKey($sectionId))->sharedLock()->firstOrFail();

        $section = CourseSection::whereKey($sectionId)->lockForUpdate()->firstOrFail();
        if (HocPhiService::available() && DB::table('tuition_invoices')->where('student_id', $student->id)->where('semester_id', $section->semester_id)->exists()) {
            throw ValidationException::withMessages(['hoc_phan' => 'Học phí học kỳ này đã chốt. Vui lòng liên hệ Phòng Đào tạo.']);
        }

        return $section;
    }

    private function dotDangMo(CourseSection $section): RegistrationPeriod
    {
        $gateOpen = (bool) DB::table('registration_gate')->where('id', 1)->sharedLock()->value('is_open');
        $period = RegistrationPeriod::where('semester_id', $section->semester_id)
            ->currentlyOpen($gateOpen)
            ->orderBy('end_date')
            ->orderBy('id')
            ->sharedLock()
            ->first();

        if (! $period) {
            throw ValidationException::withMessages(['hoc_phan' => 'Học kỳ này hiện không trong thời gian đăng ký hoặc hủy học phần.']);
        }

        return $period;
    }

    private function kiemTraTienQuyet(Student $student, CourseSection $section): void
    {
        $prerequisites = $section->course->prerequisites()->get(['courses.id', 'courses.course_code']);
        if ($prerequisites->isEmpty()) {
            return;
        }

        $passedSectionIds = $student->grades()->complete()
            ->whereIn('section_id', $student->enrollments()->registered()->select('section_id'))
            ->whereHas('section', fn ($class) => $class->where('grade_status', CourseSection::GRADES_PUBLISHED)
                ->whereIn('course_id', $prerequisites->modelKeys()))
            ->get()->filter(fn ($grade) => $grade->passed())->pluck('section_id');
        $passedCourseIds = CourseSection::whereKey($passedSectionIds)->pluck('course_id');
        $missing = $prerequisites->whereNotIn('id', $passedCourseIds)->pluck('course_code');

        if ($missing->isNotEmpty()) {
            throw ValidationException::withMessages(['hoc_phan' => 'Bạn chưa đạt môn tiên quyết: '.$missing->implode(', ').'.']);
        }
    }

    private function kiemTraTrungLich(Collection $classes, CourseSection $section): void
    {
        // Với hai lớp đã xếp lịch theo ngày, trigger đăng ký kiểm tra buổi thực tế và cả lịch thi.
        if (LichHocService::available() && DB::table('section_sessions')->where('section_id', $section->id)->exists()) {
            $dated = DB::table('section_sessions')->whereIn('section_id', $classes->modelKeys())->distinct()->pluck('section_id');
            $classes = $classes->whereNotIn('id', $dated);
        }
        $targetSlots = $section->schedules;

        foreach ($classes as $registered) {
            foreach ($registered->schedules as $existingSlot) {
                if ($targetSlots->contains(fn (SectionSchedule $slot) => $this->trungGio($existingSlot, $slot))) {
                    throw ValidationException::withMessages(['hoc_phan' => "Lịch học trùng với lớp {$registered->section_code}."]);
                }
            }
        }
    }

    private function trungGio(SectionSchedule $first, SectionSchedule $second): bool
    {
        return (int) $first->day_of_week === (int) $second->day_of_week
            && strtotime($first->start_time) < strtotime($second->end_time)
            && strtotime($second->start_time) < strtotime($first->end_time);
    }
}
