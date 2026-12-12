<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Lecturer;
use App\Models\Notification;
use App\Models\Role;
use App\Models\SectionSchedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LecturerFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $lecturerUser;
    protected User $otherLecturerUser;
    protected CourseSection $mySection;
    protected CourseSection $otherSection;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $lecturerRole = Role::create(['name' => 'giang_vien', 'display_name' => 'Giảng viên']);
        $studentRole = Role::create(['name' => 'sinh_vien', 'display_name' => 'Sinh viên']);

        $this->lecturerUser = User::create([
            'role_id' => $lecturerRole->id,
            'username' => 'gv.minhanh',
            'name' => 'Nguyễn Minh Anh',
            'email' => 'nguyen.minhanh@huce.edu.vn',
            'password' => Hash::make('password'),
            'phone' => '0901234568',
            'role' => 'giang_vien',
            'is_active' => true,
        ]);

        $lecturer = Lecturer::create([
            'user_id' => $this->lecturerUser->id,
            'lecturer_code' => 'GV001',
            'fullname' => 'Nguyễn Minh Anh',
            'department' => 'Khoa Công nghệ thông tin',
            'specialization' => 'Công nghệ phần mềm',
            'office' => 'Nhà B · Phòng 402',
            'status' => 'Đang công tác',
        ]);

        $this->otherLecturerUser = User::create([
            'role_id' => $lecturerRole->id,
            'username' => 'gv.thuha',
            'name' => 'Trần Thu Hà',
            'email' => 'tran.thuha@huce.edu.vn',
            'password' => Hash::make('password'),
            'role' => 'giang_vien',
            'is_active' => true,
        ]);

        $otherLecturer = Lecturer::create([
            'user_id' => $this->otherLecturerUser->id,
            'lecturer_code' => 'GV002',
            'fullname' => 'Trần Thu Hà',
            'department' => 'Khoa Công nghệ thông tin',
            'status' => 'Đang công tác',
        ]);

        $semester = Semester::create([
            'semester_code' => 'HK1-2026-2027',
            'semester_name' => 'Học kỳ 1',
            'academic_year' => '2026–2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-01-18',
            'status' => 'Đang diễn ra',
            'is_active' => true,
        ]);

        $course = Course::create([
            'course_code' => 'WEB302',
            'course_name' => 'Lập trình Web',
            'credits' => 3,
        ]);

        $this->mySection = CourseSection::create([
            'course_id' => $course->id,
            'semester_id' => $semester->id,
            'lecturer_id' => $lecturer->id,
            'section_code' => 'WEB302.01',
            'capacity' => 40,
            'current_enrollment' => 1,
            'status' => 'Đang mở',
            'grade_status' => 'Đang nhập',
        ]);

        $this->otherSection = CourseSection::create([
            'course_id' => $course->id,
            'semester_id' => $semester->id,
            'lecturer_id' => $otherLecturer->id,
            'section_code' => 'DBI202.01',
            'capacity' => 35,
            'current_enrollment' => 0,
            'status' => 'Đang mở',
            'grade_status' => 'Chưa nhập',
        ]);

        SectionSchedule::create([
            'section_id' => $this->mySection->id,
            'day_of_week' => 3,
            'day_of_week_text' => 'Thứ Ba',
            'start_period' => 1,
            'end_period' => 3,
            'start_time' => '07:00',
            'end_time' => '09:30',
            'room' => 'Phòng A203',
        ]);

        $studentUser = User::create([
            'role_id' => $studentRole->id,
            'username' => '22A10001',
            'name' => 'Nguyễn An',
            'email' => 'nguyen.an@huce.edu.vn',
            'password' => Hash::make('password'),
            'role' => 'sinh_vien',
            'is_active' => true,
        ]);

        $this->student = Student::create([
            'user_id' => $studentUser->id,
            'student_code' => '22A10001',
            'fullname' => 'Nguyễn An',
            'class_name' => '68PM2',
            'status' => 'Đang học',
        ]);

        Enrollment::create([
            'student_id' => $this->student->id,
            'section_id' => $this->mySection->id,
            'status' => 'Đã đăng ký',
        ]);

        Notification::create([
            'title' => 'Thông báo lịch khóa điểm',
            'content' => 'Giảng viên hoàn tất điểm đúng hạn.',
            'scope' => 'Giảng viên',
            'status' => 'Đã thông báo',
            'published_at' => now(),
        ]);
    }

    public function test_all_six_lecturer_screens_render_real_database_data(): void
    {
        $this->actingAs($this->lecturerUser);

        $this->get('/giang-vien/dashboard')->assertStatus(200)->assertSee('Nguyễn Minh Anh')->assertSee('WEB302.01');
        $this->get('/giang-vien/lop-hoc-phan')->assertStatus(200)->assertSee('WEB302.01')->assertDontSee('DBI202.01');
        $this->get('/giang-vien/thoi-khoa-bieu')->assertStatus(200)->assertSee('WEB302.01')->assertSee('Phòng A203');
        $this->get('/giang-vien/nhap-diem?section=WEB302.01')->assertStatus(200)->assertSee('TỔNG KẾT')->assertSee('Nguyễn An');
        $this->get('/giang-vien/thong-bao')->assertStatus(200)->assertSee('Thông báo lịch khóa điểm');
        $this->get('/giang-vien/ho-so')->assertStatus(200)->assertSee('GV001')->assertSee('nguyen.minhanh@huce.edu.vn');
    }

    public function test_lecturer_cannot_submit_grades_for_unassigned_section(): void
    {
        $response = $this->actingAs($this->lecturerUser)->post('/giang-vien/nhap-diem', [
            'section_code' => $this->otherSection->section_code,
            'grades' => [],
        ]);

        $response->assertStatus(403);
    }

    public function test_lecturer_can_save_grades_and_calculate_final_score(): void
    {
        $response = $this->actingAs($this->lecturerUser)->post('/giang-vien/nhap-diem', [
            'section_code' => 'WEB302.01',
            'grades' => [
                $this->student->id => [
                    'attendance' => 9.0,
                    'midterm' => 8.0,
                    'final_exam' => 8.5,
                ],
            ],
        ]);

        $response->assertRedirect(route('giangvien.nhapdiem', ['section' => 'WEB302.01']));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('grades', [
            'section_id' => $this->mySection->id,
            'student_id' => $this->student->id,
            'final_score' => 8.40,
            'letter_grade' => 'B+',
            'status' => 'Đạt',
        ]);
    }
}
