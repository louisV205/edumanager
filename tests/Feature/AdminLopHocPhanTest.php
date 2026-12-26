<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\SectionSchedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminLopHocPhanTest extends TestCase
{
    use RefreshDatabase;

    protected Semester $semester;

    protected Course $course;

    protected Lecturer $lecturer1;

    protected Lecturer $lecturer2;

    protected CourseSection $section1;

    protected CourseSection $section2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'admin', 'username' => 'admin', 'is_active' => true]));

        $role = Role::create(['name' => 'giang_vien', 'display_name' => 'Giảng viên']);

        $u1 = User::create([
            'role_id' => $role->id, 'username' => 'gv.minhanh', 'name' => 'Nguyễn Minh Anh',
            'email' => 'gv1@huce.edu.vn', 'password' => Hash::make('password'), 'role' => 'giang_vien', 'is_active' => true,
        ]);
        $this->lecturer1 = Lecturer::create([
            'user_id' => $u1->id, 'lecturer_code' => 'GV001', 'fullname' => 'Nguyễn Minh Anh', 'status' => 'Đang công tác',
        ]);

        $u2 = User::create([
            'role_id' => $role->id, 'username' => 'gv.thuha', 'name' => 'Trần Thu Hà',
            'email' => 'gv2@huce.edu.vn', 'password' => Hash::make('password'), 'role' => 'giang_vien', 'is_active' => true,
        ]);
        $this->lecturer2 = Lecturer::create([
            'user_id' => $u2->id, 'lecturer_code' => 'GV002', 'fullname' => 'Trần Thu Hà', 'status' => 'Đang công tác',
        ]);

        $this->semester = Semester::create([
            'semester_code' => 'HK1-2026-2027', 'semester_name' => 'Học kỳ 1', 'academic_year' => '2026–2027',
            'start_date' => '2026-09-01', 'end_date' => '2027-01-18', 'status' => 'Đang diễn ra', 'is_active' => true,
        ]);

        $this->course = Course::create(['course_code' => 'WEB302', 'course_name' => 'Lập trình Web', 'credits' => 3]);

        $this->section1 = CourseSection::create([
            'course_id' => $this->course->id, 'semester_id' => $this->semester->id, 'lecturer_id' => $this->lecturer1->id,
            'section_code' => 'WEB302.01', 'capacity' => 40, 'current_enrollment' => 10, 'status' => 'Đang mở',
        ]);
        SectionSchedule::create([
            'section_id' => $this->section1->id, 'day_of_week' => 2, 'day_of_week_text' => 'Thứ Hai',
            'start_period' => 1, 'end_period' => 3, 'room' => 'Phòng A203',
        ]);

        $this->section2 = CourseSection::create([
            'course_id' => $this->course->id, 'semester_id' => $this->semester->id, 'lecturer_id' => $this->lecturer2->id,
            'section_code' => 'WEB302.02', 'capacity' => 40, 'current_enrollment' => 0, 'status' => 'Sắp mở',
        ]);
        SectionSchedule::create([
            'section_id' => $this->section2->id, 'day_of_week' => 4, 'day_of_week_text' => 'Thứ Tư',
            'start_period' => 4, 'end_period' => 6, 'room' => 'Phòng B105',
        ]);
    }

    public function test_capacity_uses_actual_registrations_and_rejects_invalid_fields(): void
    {
        $url = '/admin/lop-hoc-phan/'.$this->section2->id;
        $data = ['capacity' => 11, 'status' => 'Sắp mở', 'schedule_text' => 'Thứ Tư · Tiết 4–6',
            'room' => 'Phòng B105', 'lecturer_id' => $this->lecturer2->id];
        $this->put($url, ['lecturer_id' => [$this->lecturer2->id], 'schedule_text' => [$data['schedule_text']]] + $data)
            ->assertSessionHasErrors(['lecturer_id', 'schedule_text']);
        foreach (range(1, 11) as $number) {
            $user = User::factory()->create(['role' => 'sinh_vien', 'username' => 'sv'.$number]);
            $student = Student::create(['user_id' => $user->id, 'student_code' => 'SV'.$number, 'fullname' => 'Sinh viên '.$number]);
            $this->section2->enrollments()->create(['student_id' => $student->id, 'status' => Enrollment::REGISTERED]);
        }
        $this->put($url, ['capacity' => 10] + $data)->assertSessionHasErrors('capacity');
        $this->assertSame(40, $this->section2->fresh()->capacity);
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->assertSame(11, $this->section2->fresh()->current_enrollment);
        $this->assertSame(11, $this->section2->fresh()->capacity);
    }

    public function test_create_reports_duplicate_code_and_invalid_fields_together(): void
    {
        $this->post('/admin/lop-hoc-phan', [
            'section_code' => ' web302.01 ', 'capacity' => 9, 'status' => 'Lỗi',
            'lecturer_id' => -1, 'room' => '  ', 'schedule_text' => 'Thứ Tám',
        ])->assertSessionHasErrors(['section_code', 'capacity', 'course_id', 'semester_id',
            'lecturer_id', 'status', 'room', 'schedule_text']);
        $this->assertDatabaseCount('course_sections', 2);
        $this->assertDatabaseCount('section_schedules', 2);
    }

    #[TestWith(['grades', 'điểm'])]
    #[TestWith(['grade_versions', 'lịch sử nhập điểm'])]
    #[TestWith(['attendance_records', 'điểm danh'])]
    #[TestWith(['notifications', 'thông báo liên kết'])]
    #[TestWith(['enrollments', 'lịch sử đăng ký'])]
    public function test_finished_section_with_zero_occupancy_protects_each_link(string $table, string $reason): void
    {
        $this->section2->update(['status' => 'Đã kết thúc']);
        $student = Student::create(['user_id' => User::factory()->create(['role' => 'sinh_vien', 'username' => 'QA001'])->id,
            'student_code' => 'QA001', 'fullname' => 'Sinh viên thử']);
        $key = ['section_id' => $this->section2->id];
        DB::table($table)->insert($key + match ($table) {
            'grades' => ['student_id' => $student->id, 'midterm_score' => 0],
            'grade_versions' => ['lecturer_id' => $this->lecturer2->id, 'action' => 'save', 'scores' => '[]', 'created_at' => now()],
            'attendance_records' => ['student_id' => $student->id, 'session_date' => '2026-10-07'],
            'notifications' => ['title' => 'Tin lớp', 'content' => 'Thông báo'],
            'enrollments' => ['student_id' => $student->id, 'status' => 'Đã hủy'],
        });
        $this->delete('/admin/lop-hoc-phan/'.$this->section2->id)->assertSessionHasErrors('delete');
        $message = session('errors')->first('delete');
        $this->assertStringContainsString($reason, $message);
        $this->assertStringNotContainsString('Hãy chuyển trạng thái', $message);
        $this->assertModelExists($this->section2);
        $this->assertDatabaseHas($table, $key);
        $this->assertDatabaseHas('section_schedules', $key);
    }

    public function test_section_index_displays_real_database_data(): void
    {
        $response = $this->get('/admin/lop-hoc-phan');
        $response->assertStatus(200);
        $response->assertSee('WEB302.01');
        $response->assertSee('WEB302.02');
        $response->assertSee('Nguyễn Minh Anh');
    }

    public function test_section_search_and_filters_work(): void
    {
        $search = $this->get('/admin/lop-hoc-phan?q=WEB302.01');
        $search->assertStatus(200);
        $search->assertSee('WEB302.01');
        $search->assertSee('Tổng: <strong>1 lớp</strong>', false);

        $status = $this->get('/admin/lop-hoc-phan?status='.urlencode('Sắp mở'));
        $status->assertStatus(200);
        $status->assertSee('WEB302.02');
        $status->assertSee('Tổng: <strong>1 lớp</strong>', false);
    }

    public function test_schedule_conflict_is_blocked_and_crud_succeeds(): void
    {
        // Cố tạo lớp trùng lịch giảng viên 1 (Thứ Hai Tiết 1-3) -> phải bị chặn
        $conflict = $this->post('/admin/lop-hoc-phan', [
            'section_code' => 'WEB302.99',
            'course_id' => $this->course->id,
            'semester_id' => $this->semester->id,
            'lecturer_id' => $this->lecturer1->id,
            'schedule_text' => 'Thứ Hai · Tiết 1–3',
            'room' => 'Phòng C301',
            'capacity' => 40,
            'status' => 'Đang mở',
        ]);
        $conflict->assertSessionHasErrors('schedule');
        $this->assertDatabaseMissing('course_sections', ['section_code' => 'WEB302.99']);

        // Tạo lớp không trùng lịch -> thành công
        $create = $this->post('/admin/lop-hoc-phan', [
            'section_code' => 'WEB302.03',
            'course_id' => $this->course->id,
            'semester_id' => $this->semester->id,
            'lecturer_id' => $this->lecturer1->id,
            'schedule_text' => 'Thứ Bảy · Tiết 7–9',
            'room' => 'Phòng B3-501',
            'capacity' => 40,
            'status' => 'Đang mở',
        ]);
        $create->assertRedirect(route('admin.lophocphan'));
        $this->assertDatabaseHas('course_sections', ['section_code' => 'WEB302.03']);

        // Phân công giảng viên 2 sang Thứ Sáu Tiết 1-3 cho section2
        $assign = $this->post('/admin/lop-hoc-phan/'.$this->section2->id.'/phan-cong', [
            'lecturer_id' => $this->lecturer2->id,
            'schedule_text' => 'Thứ Sáu · Tiết 1–3',
            'room' => 'Phòng C1-204',
        ]);
        $assign->assertRedirect(route('admin.lophocphan'));
        $this->assertDatabaseHas('section_schedules', [
            'section_id' => $this->section2->id,
            'room' => 'Phòng C1-204',
        ]);

        // Xóa section2 (chưa có SV đăng ký)
        $delete = $this->delete('/admin/lop-hoc-phan/'.$this->section2->id);
        $delete->assertRedirect(route('admin.lophocphan'));
        $this->assertDatabaseMissing('course_sections', ['id' => $this->section2->id]);
    }
}
