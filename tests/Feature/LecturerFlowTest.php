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
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDOException;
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
        $this->travelTo(Carbon::parse('2026-11-16 08:00', 'Asia/Ho_Chi_Minh'));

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

    public function test_only_published_grades_reach_students_and_publishing_locks_the_class(): void
    {
        $this->actingAs($this->lecturerUser);
        $url = route('giangvien.nhapdiem.store');
        $data = [
            'section_code' => 'WEB302.01',
            'grades' => [$this->student->id => ['attendance' => 10, 'midterm' => 10, 'final_exam' => 3]],
        ];
        $this->post($url, $data + ['action' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame('Đang nhập', $this->mySection->fresh()->grade_status);
        $this->post($url, $data + ['action' => 'finish'])->assertSessionHasNoErrors();
        $this->assertSame('Đã hoàn tất', $this->mySection->fresh()->grade_status);
        $this->actingAs($this->student->user)->get('/sinhvien/ket-qua')->assertSee('Chưa công bố');

        $this->actingAs($this->lecturerUser)->post($url, ['section_code' => 'WEB302.01', 'action' => 'publish'])->assertSessionHasErrors('action');
        $this->submitAndApprove();
        $this->post($this->reviewUrl(), $this->decision('publish'))->assertSessionHasNoErrors();
        $this->post($this->reviewUrl(), $this->decision('publish'))->assertSessionHasErrors('grades');
        $this->actingAs($this->lecturerUser);
        $this->assertDatabaseHas('grades', [
            'student_id' => $this->student->id, 'final_score' => 5.8, 'letter_grade' => 'F',
            'status' => 'Học lại', 'is_locked' => true,
        ]);
        $this->post($url, $data)->assertSessionHasErrors('grades');
        $this->assertSame(CourseSection::GRADES_PUBLISHED, $this->mySection->fresh()->grade_status);
        $this->actingAs($this->student->user)->get('/sinhvien/ket-qua')->assertSee('Không đạt')->assertViewHas('passedCredits', 0);
        $this->assertStringContainsString('Không đạt', $this->get('/sinhvien/ket-qua?export=csv')->streamedContent());
    }

    public function test_incomplete_grades_and_invalid_scores_cannot_be_finalized(): void
    {
        $this->actingAs($this->lecturerUser);
        $data = ['section_code' => 'WEB302.01', 'action' => 'finish'];
        $this->post('/giang-vien/nhap-diem', $data)->assertSessionHasErrors('grades');
        $this->post('/giang-vien/nhap-diem', $data + ['grades' => [$this->student->id => ['attendance' => 11]]])
            ->assertSessionHasErrors('grades.'.$this->student->id.'.attendance');
        $this->assertDatabaseCount('grades', 0);
    }

    public function test_finishing_incomplete_grades_keeps_a_draft_and_warns_the_lecturer(): void
    {
        $this->actingAs($this->lecturerUser);

        $response = $this->post('/giang-vien/nhap-diem', [
            'section_code' => 'WEB302.01',
            'action' => 'finish',
            'grades' => [$this->student->id => ['attendance' => 8]],
        ]);

        $response->assertSessionHasErrors([
            'grades' => 'Đã lưu tạm điểm vừa nhập, nhưng chưa đủ điểm của cả lớp để hoàn tất. Hãy nhập đủ điểm tất cả sinh viên hoặc dùng Lưu nháp.',
        ]);
        $this->assertSame('Đang nhập', $this->mySection->fresh()->grade_status);
        $this->assertDatabaseHas('grades', [
            'section_id' => $this->mySection->id, 'student_id' => $this->student->id,
            'attendance_score' => 8, 'final_exam_score' => null, 'is_locked' => false,
        ]);
        $this->assertDatabaseHas('grade_versions', [
            'section_id' => $this->mySection->id, 'lecturer_id' => $this->mySection->lecturer_id, 'action' => 'draft',
        ]);
    }

    public function test_lecturer_navigation_keeps_section_and_respects_semester_dates(): void
    {
        $this->otherSection->update(['lecturer_id' => $this->mySection->lecturer_id]);
        $this->actingAs($this->lecturerUser)->get('/giang-vien/dashboard')
            ->assertSee(route('giangvien.nhapdiem', ['section' => 'WEB302.01']))
            ->assertSee(route('giangvien.thoikhoabieu', ['section' => 'WEB302.01', 'week' => 0]));
        $this->get('/giang-vien/nhap-diem?section=WEB302.01')->assertViewHas('selectedCode', 'WEB302.01');
        $this->get('/giang-vien/nhap-diem?section=wrong')->assertRedirect(route('giangvien.lophocphan'));
        $this->get('/giang-vien/thoi-khoa-bieu?week=1&section=WEB302.01')
            ->assertOk()->assertSee('name="week" value="1"', false)->assertSee('Phòng A203');
        $this->get('/giang-vien/thoi-khoa-bieu?week=20')->assertDontSee('Phòng A203');
    }

    public function test_grades_for_a_large_class_are_saved_per_page_but_finalized_together(): void
    {
        $this->actingAs($this->lecturerUser);
        $studentIds = [$this->student->id];
        for ($i = 2; $i <= 11; $i++) {
            $account = User::factory()->create(['username' => 'sv.test.'.$i, 'role' => 'sinh_vien']);
            $student = Student::create(['user_id' => $account->id, 'student_code' => 'QA'.$i, 'fullname' => 'Sinh viên '.$i]);
            $this->mySection->enrollments()->create(['student_id' => $student->id, 'status' => Enrollment::REGISTERED]);
            $studentIds[] = $student->id;
        }

        $url = route('giangvien.nhapdiem');
        $this->get($url.'?section=WEB302.01')->assertSee('Trang sau')->assertDontSee('QA11');
        $this->get($url.'?section=WEB302.01&page=2')->assertSee('Trang trước')->assertSee('QA11');
        $class = ['section_code' => 'WEB302.01'];
        $score = ['attendance' => 4, 'midterm' => 4, 'final_exam' => 4];
        $rows = array_fill_keys(array_slice($studentIds, 0, 10), $score);
        $this->post($url, $class + ['action' => 'draft', 'grades' => $rows])->assertSessionHasNoErrors();
        $this->post($url, $class + ['action' => 'finish', 'grades' => $rows])->assertSessionHasErrors('grades');
        $this->assertDatabaseCount('grades', 10);
        $this->post($url, $class + ['action' => 'finish', 'grades' => [$studentIds[10] => $score]])->assertSessionHasNoErrors();
        $this->submitAndApprove();
        $this->post($this->reviewUrl(), $this->decision('publish'))->assertSessionHasNoErrors();
        $this->actingAs($this->lecturerUser);
        $this->assertSame(11, $this->mySection->grades()->where('is_locked', true)->where('status', 'Đạt')->count());
        $this->get('/giang-vien/lop-hoc-phan?status='.urlencode('Đã công bố'))->assertOk()->assertSee('11 / 11 SV');
    }

    public function test_lecturer_class_list_preserves_search_and_has_real_pages(): void
    {
        for ($i = 2; $i <= 11; $i++) {
            $section = $this->mySection->replicate();
            $section->section_code = sprintf('WEB302.%02d', $i);
            $section->current_enrollment = 0;
            $section->save();
        }
        $this->actingAs($this->lecturerUser)->get('/giang-vien/lop-hoc-phan?keyword=WEB302')
            ->assertOk()->assertSee('Trang sau')->assertSee('keyword=WEB302')->assertDontSee('WEB302.11');
        $this->get('/giang-vien/lop-hoc-phan?keyword=WEB302&page=2')->assertSee('Trang trước')->assertSee('WEB302.11');
    }

    public function test_lecturer_roster_modal_csv_export_and_semester_context(): void
    {
        $nextSemester = Semester::create([
            'semester_code' => 'HK2-2026-2027',
            'semester_name' => 'Học kỳ 2 · 2026–2027',
            'academic_year' => '2026-2027',
            'start_date' => '2027-01-20',
            'end_date' => '2027-05-30',
            'status' => 'Sắp diễn ra',
            'is_active' => false,
        ]);

        $this->actingAs($this->lecturerUser);

        // 1. Sidebar unread badge + không lặp năm học + hiển thị tín chỉ/khoa + danh sách SV trong modal
        $classPage = $this->get('/giang-vien/lop-hoc-phan?keyword=WEB');
        $classPage->assertOk()
            ->assertSee('sidebar-unread-badge', false)
            ->assertSee('3 tín chỉ · Khoa Công nghệ thông tin')
            ->assertDontSee('Giảng viên: Nguyễn Minh Anh')
            ->assertDontSee('Học kỳ 2 · 2026–2027 · 2026-2027')
            ->assertSee('Học kỳ 2 · 2026–2027')
            ->assertSee('22A10001')
            ->assertSee('name="keyword" value="WEB"', false)
            ->assertViewHas('danhSachLop', fn ($list) => ($list[0]['students_list'][0]['fullname'] ?? '') === 'Nguyễn An');

        // 2. Chuyển học kỳ trên trang Nhập điểm khi URL cũ còn dính section kỳ trước không bị lỗi redirect
        $switchRes = $this->get('/giang-vien/nhap-diem?semester_id='.$nextSemester->id.'&section=WEB302.01');
        $switchRes->assertOk();

        // Quay lại học kỳ 1, lưu điểm và xuất CSV bảng điểm
        $this->get('/giang-vien/nhap-diem?semester_id='.$this->mySection->semester_id);
        $this->post('/giang-vien/nhap-diem', [
            'section_code' => 'WEB302.01',
            'action' => 'draft',
            'grades' => [
                $this->student->id => ['attendance' => 8, 'midterm' => 7, 'final_exam' => 9],
            ],
        ])->assertSessionHasNoErrors();

        $csv = $this->get('/giang-vien/nhap-diem?section=WEB302.01&export=csv');
        $csv->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringContainsString('22A10001', $content);
        $this->assertStringContainsString('Nguyễn An', $content);
        $this->assertStringContainsString('8.30', $content);
        $this->assertStringContainsString('B+', $content);
    }

    public function test_grade_history_failure_rolls_back_all_students_and_allows_retry(): void
    {
        $account = User::factory()->create(['username' => 'sv.retry', 'role' => 'sinh_vien']);
        $other = Student::create(['user_id' => $account->id, 'student_code' => 'QA02', 'fullname' => 'Sinh viên QA']);
        $this->mySection->enrollments()->create(['student_id' => $other->id, 'status' => Enrollment::REGISTERED]);

        $url = route('giangvien.nhapdiem.store');
        $page = route('giangvien.nhapdiem', ['section' => 'WEB302.01']);
        $rows = array_fill_keys([$this->student->id, $other->id], ['attendance' => 8, 'midterm' => 8, 'final_exam' => 8]);
        $finish = ['section_code' => 'WEB302.01', 'action' => 'finish', 'grades' => $rows];
        $fail = true;
        DB::connection()->beforeExecuting(static function (string $sql) use (&$fail): void {
            if ($fail && str_starts_with($sql, 'insert into') && str_contains($sql, 'grade_versions')) {
                $fail = false;
                throw new PDOException('Simulated snapshot failure');
            }
        });

        $this->actingAs($this->lecturerUser)->from($page)->post($url, $finish)
            ->assertRedirect($page)->assertSessionHasErrors('grades')->assertSessionMissing('success')
            ->assertSessionHasInput('grades', $rows);
        $this->assertDatabaseCount('grades', 0);
        $this->assertDatabaseCount('grade_versions', 0);
        $this->assertSame($this->mySection->grade_status, $this->mySection->fresh()->grade_status);
        $this->withCookie(config('session.cookie'), session()->getId())->get($page)->assertSee('Không thể lưu bảng điểm')->assertDontSee('Simulated snapshot failure');
        $this->post($url, $finish)->assertSessionHasNoErrors();
        $this->get($page)->assertOk();

        $this->submitAndApprove();
        $page = '/admin/duyet-diem';
        $fail = true;
        $this->from($page)->post($this->reviewUrl(), $this->decision('publish'))->assertRedirect($page)->assertSessionHasErrors('grades')->assertSessionMissing('success');
        $this->assertSame('Đã duyệt', $this->mySection->fresh()->grade_status);
        $this->assertSame(2, $this->mySection->grades()->where('is_locked', false)->where('final_score', 8)->count());
        $this->assertDatabaseCount('grade_versions', 3);
        $this->withCookie(config('session.cookie'), session()->getId())->get($page)->assertSee('Không thể công bố điểm');
        $this->post($this->reviewUrl(), $this->decision('publish'))->assertSessionHasNoErrors();
        $this->assertSame(2, $this->mySection->grades()->where('is_locked', true)->count());
        $this->assertDatabaseCount('grade_versions', 4);
    }

    private function reviewUrl(): string
    {
        return '/admin/duyet-diem/'.$this->mySection->id;
    }

    private function decision(string $action): array
    {
        return ['action' => $action, 'version' => DB::table('grade_versions')->where('section_id', $this->mySection->id)->max('id')];
    }

    private function submitAndApprove(): void
    {
        $this->actingAs($this->lecturerUser)->post(route('giangvien.nhapdiem.store'), ['section_code' => 'WEB302.01', 'action' => 'submit'])->assertSessionHasNoErrors();
        $this->assertSame('Chờ duyệt', $this->mySection->fresh()->grade_status);
        $admin = User::factory()->create(['username' => 'reviewer', 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin);
        $this->get('/admin/duyet-diem')->assertOk()->assertSee('WEB302.01');
        $this->post($this->reviewUrl(), $this->decision('approve'))->assertSessionHasNoErrors();
        $this->assertSame('Đã duyệt', $this->mySection->fresh()->grade_status);
        $this->actingAs($this->student->user)->get('/sinhvien/ket-qua')->assertSee('Chưa công bố');
        $this->actingAs($admin);
    }

    public function test_rejection_requires_reason_and_stale_approval_is_blocked(): void
    {
        $url = route('giangvien.nhapdiem.store');
        $data = ['section_code' => 'WEB302.01'];
        $finish = $data + ['action' => 'finish', 'grades' => [$this->student->id => ['attendance' => 8, 'midterm' => 8, 'final_exam' => 8]]];
        $this->actingAs($this->lecturerUser)->post($url, $finish)->assertSessionHasNoErrors();
        $this->post($url, $data + ['action' => 'submit'])->assertSessionHasNoErrors();
        $this->post($url, $finish)->assertSessionHasErrors('grades');
        $old = $this->decision('approve');
        $this->post($this->reviewUrl(), $old)->assertForbidden();
        $admin = User::factory()->create(['username' => 'reviewer', 'role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->post($this->reviewUrl(), $this->decision('publish'))->assertSessionHasErrors('grades');
        $this->post($this->reviewUrl(), $this->decision('reject'))->assertSessionHasErrors('reason');
        $this->post($this->reviewUrl(), $this->decision('reject') + ['reason' => 'Kiểm tra điểm thi'])->assertSessionHasNoErrors();
        $this->actingAs($this->lecturerUser)->get('/giang-vien/nhap-diem?section=WEB302.01')->assertSee('Kiểm tra điểm thi');
        $this->post($url, $finish)->assertSessionHasNoErrors();
        $this->post($url, $data + ['action' => 'submit'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post($this->reviewUrl(), $old)->assertSessionHasErrors('grades');
        $this->assertSame('Chờ duyệt', $this->mySection->fresh()->grade_status);
    }
}
