<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AcademicCalendarTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teacher;

    private User $student;

    private CourseSection $section;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(Carbon::parse('2026-11-18 10:00', 'Asia/Ho_Chi_Minh'));
        $this->seed();
        DB::table('registration_gate')->where('id', 1)->update(['is_open' => true]);
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->teacher = User::where('username', 'GV00128')->firstOrFail();
        $this->student = User::where('username', '22A10001')->firstOrFail();
        $this->section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
    }

    private function requireMysql(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('Lịch theo ngày sử dụng view và trigger MySQL 8.');
        }
    }

    private function plan(): array
    {
        return ['section_id' => $this->section->id, 'lecturer_id' => $this->teacher->lecturer->id,
            'session_count' => 2, 'date' => '2026-11-17', 'start_time' => '07:00', 'end_time' => '09:30', 'room' => 'Phòng A203'];
    }

    public function test_admin_can_finish_and_delete_an_empty_section_with_a_dated_calendar(): void
    {
        $this->requireMysql();
        $this->actingAs($this->admin)->post('/admin/lich-hoc/tao-lich', $this->plan())->assertSessionHasNoErrors();
        $this->post('/admin/lop-nguyen-vong', [
            'section_code' => 'INT101-NV1', 'capacity' => 35, 'date' => '2026-11-18',
            'semester_id' => $this->section->semester_id, 'course_id' => $this->section->course_id,
        ] + $this->plan())->assertSessionHasNoErrors();
        $section = CourseSection::where('section_code', 'INT101-NV1')->firstOrFail();
        $filter = ['section_id' => $section->id];
        $url = '/admin/lop-hoc-phan/'.$section->id;
        $session = DB::table('section_sessions')->where($filter)->where('session_no', 1)->firstOrFail();
        $this->actingAs($this->teacher)->post('/giang-vien/thoi-khoa-bieu/yeu-cau', [
            'session_id' => $session->id, 'request_type' => 'pause', 'reason' => 'Nghỉ',
        ])->assertSessionHasNoErrors();
        $this->delete($url)->assertForbidden();
        $this->actingAs($this->admin)->patch('/admin/lich-hoc/buoi/'.$session->id, [
            'date' => '2026-11-18', 'room' => 'P12', 'reason' => 'Đổi phòng',
            'status' => 'scheduled', 'is_provisional' => 0,
        ] + $this->plan())->assertSessionHasNoErrors();
        $this->assertDatabaseHas('session_changes', ['session_id' => $session->id]);
        $this->assertDatabaseHas('schedule_change_requests', $filter);
        $this->assertDatabaseHas('section_sessions', $filter + ['session_no' => 0]);

        $edit = ['capacity' => 35, 'status' => 'Đã kết thúc', 'lecturer_id' => $section->lecturer_id];
        $this->put($url, ['room' => 'Khác'] + $edit)->assertSessionHasErrors('schedule');
        $this->assertSame('Đang mở', $section->fresh()->status);
        $this->put($url, $edit)->assertSessionHasNoErrors();
        $this->assertSame('Đã kết thúc', $section->fresh()->status);
        $this->assertDatabaseHas('section_sessions', ['id' => $session->id, 'room' => 'P12']);
        $this->delete('/admin/lop-hoc-phan/'.$this->section->id)->assertSessionHasErrors('delete');
        $this->delete($url, ['_filters' => ['q' => 'INT101']])->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.lophocphan', ['q' => 'INT101']));
        $this->assertModelMissing($section);
        $this->assertDatabaseMissing('session_changes', ['session_id' => $session->id]);
        foreach (['section_sessions', 'schedule_change_requests', 'section_schedules'] as $table) {
            $this->assertDatabaseMissing($table, $filter);
        }
        $this->assertSame(3, DB::table('section_sessions')->where('section_id', $this->section->id)->count());
    }

    public function test_requested_section_preserves_capacity_limits_and_validates_time_fields(): void
    {
        $this->requireMysql();
        $form = ['section_code' => 'QA-NV', 'capacity' => 1, 'semester_id' => $this->section->semester_id,
            'course_id' => $this->section->course_id] + $this->plan();
        $this->actingAs($this->admin)->post('/admin/lop-nguyen-vong', ['end_time' => '07:00', 'room' => ''] + $form)
            ->assertSessionHasErrors(['end_time' => 'Giờ kết thúc phải sau giờ bắt đầu.', 'room']);
        $this->assertDatabaseMissing('course_sections', ['section_code' => 'QA-NV']);
        $this->post('/admin/lop-nguyen-vong', $form)->assertSessionHasNoErrors();
        $section = CourseSection::where('section_code', 'QA-NV')->firstOrFail();
        $url = '/admin/lop-hoc-phan/'.$section->id;
        $this->put($url, ['status' => 'Đã kết thúc', 'capacity' => 1])->assertSessionHasNoErrors();
        $this->put($url, ['status' => 'Đã kết thúc', 'capacity' => 10001])->assertSessionHasErrors('capacity');
        $this->assertSame(1, $section->fresh()->capacity);
        $this->assertDatabaseHas('section_sessions', ['section_id' => $section->id]);
    }

    public function test_calendar_skips_holidays_and_rejects_duplicate_generation(): void
    {
        $this->requireMysql();
        DB::table('campus_holidays')->insert(['closed_on' => '2026-11-24', 'reason' => 'Nghỉ', 'created_by' => $this->admin->id]);
        $path = '/admin/lich-hoc/tao-lich';
        $this->actingAs($this->admin)->post($path, $this->plan())->assertSessionHasNoErrors();
        $this->post($path, $this->plan())->assertSessionHasErrors('section_id');
        $this->assertDatabaseCount('section_sessions', 3);
        foreach ([1 => '2026-11-17', 2 => '2026-12-01', 0 => '2026-12-08'] as $number => $date) {
            $this->assertDatabaseHas('section_sessions', ['section_id' => $this->section->id,
                'session_no' => $number, 'starts_at' => $date.' 07:00:00', 'room' => 'Phòng A203']);
        }
    }

    public function test_insufficient_weeks_roll_back_the_room_and_all_sessions(): void
    {
        $this->requireMysql();
        $before = $this->section->schedules()->firstOrFail()->getAttributes();
        $this->actingAs($this->admin)->post('/admin/lich-hoc/tao-lich', [
            'date' => $this->section->semester->end_date->toDateString(), 'room' => 'QA-99',
        ] + $this->plan())->assertSessionHasErrors('date');
        $this->assertDatabaseCount('section_sessions', 0);
        $this->assertSame($before, $this->section->schedules()->firstOrFail()->getAttributes());
    }

    public function test_calendar_permissions_and_term_cutoff(): void
    {
        $this->actingAs($this->student)->get('/admin/lich-hoc')->assertForbidden();
        $this->post('/admin/lich-hoc/buoi')->assertForbidden();
        $this->post('/giang-vien/thoi-khoa-bieu/yeu-cau')->assertForbidden();
        $this->actingAs($this->teacher)->get('/admin/lop-nguyen-vong')->assertForbidden();
        $this->post('/admin/lop-nguyen-vong')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/lich-hoc')->assertOk();
        $this->get('/admin/lop-nguyen-vong')->assertOk();
        $next = Semester::where('is_active', false)->firstOrFail();
        $old = Semester::create(['semester_code' => 'OLD', 'semester_name' => 'Kỳ lưu trữ',
            'start_date' => '2024-09-01', 'end_date' => '2025-01-31', 'academic_year' => '2024-2025']);
        $this->actingAs($this->student)->get('/sinhvien/thoi-khoa-bieu?semester_id='.$next->id)
            ->assertOk()->assertViewHas('semester', fn ($term) => $term->is_active)
            ->assertViewHas('semesters', fn ($terms) => ! $terms->contains($next) && ! $terms->contains($old));
        $this->actingAs($this->teacher)->get('/giang-vien/thoi-khoa-bieu?section=WEB302.01')
            ->assertOk()->assertDontSee('Kỳ lưu trữ')->assertDontSee('DBI202.02');
    }

    public function test_admin_changes_are_visible_to_both_roles_and_no_weekly_ghosts_remain(): void
    {
        $this->requireMysql();
        $this->actingAs($this->admin)->post('/admin/lich-hoc/tao-lich', $this->plan())
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('section_sessions', 3);
        $this->assertDatabaseHas('section_sessions', ['session_no' => 0, 'starts_at' => '2026-12-01 07:00:00']);
        $id = DB::table('section_sessions')->where('session_no', 1)->value('id');
        $payload = ['date' => '2026-11-20', 'room' => 'Bù 311', 'reason' => 'Đổi phòng', 'status' => 'scheduled', 'is_provisional' => 0] + $this->plan();
        $this->patch('/admin/lich-hoc/buoi/'.$id, $payload)->assertSessionHasNoErrors();
        foreach (['sinhvien' => $this->student, 'giang-vien' => $this->teacher] as $role => $user) {
            $path = '/'.$role.'/thoi-khoa-bieu?section_id='.$this->section->id;
            $this->actingAs($user)->get($path)->assertOk()->assertSee('Bù 311')
                ->assertViewHas('events', fn ($events) => $events->count() === 1 && $events->first()->starts_at === '2026-11-20 07:00:00');
            $this->get($path.'&view=term')->assertSee('Thi cuối kỳ')->assertViewHas('events', fn ($events) => $events->count() === 3);
            $this->get($path.'&week=2026-12-08')->assertViewHas('events', fn ($events) => $events->isEmpty());
        }
        $this->actingAs($this->admin)->patch('/admin/lich-hoc/buoi/'.$id, ['status' => 'paused'] + $payload)->assertSessionHasNoErrors();
        $this->actingAs($this->student)->get('/sinhvien/thoi-khoa-bieu')->assertSee('Tạm ngưng');
        $this->assertDatabaseCount('session_changes', 2);
        $this->actingAs(User::where('username', '22A10002')->firstOrFail())
            ->get('/sinhvien/thoi-khoa-bieu?section_id='.$this->section->id)->assertDontSee('Bù 311');
    }

    public function test_lecturer_can_request_changes_only_for_own_classes_and_conflicts_roll_back(): void
    {
        $this->requireMysql();
        $this->actingAs($this->admin)->post('/admin/lich-hoc/tao-lich', $this->plan())->assertSessionHasNoErrors();
        $this->post('/admin/lop-nguyen-vong', ['section_code' => 'DUP.NV', 'capacity' => 25,
            'semester_id' => $this->section->semester_id, 'course_id' => $this->section->course_id] + $this->plan())
            ->assertSessionHasErrors('lich_hoc');
        $this->assertDatabaseMissing('course_sections', ['section_code' => 'DUP.NV']);
        $this->assertDatabaseCount('section_sessions', 3);
        $request = ['session_id' => DB::table('section_sessions')->where('session_no', 1)->value('id'),
            'request_type' => 'pause', 'reason' => 'Nghỉ đột xuất'];
        $path = '/giang-vien/thoi-khoa-bieu/yeu-cau';
        $this->actingAs(User::where('username', 'GV00131')->firstOrFail())->post($path, $request)->assertNotFound();
        $this->actingAs($this->teacher)->post($path, $request)->assertSessionHasNoErrors();
        $this->post($path, $request)->assertSessionHasErrors('request_type');
        $this->assertDatabaseCount('schedule_change_requests', 1);
        $this->assertDatabaseHas('section_sessions', ['id' => $request['session_id'], 'status' => 'scheduled']);
        $this->actingAs($this->student)->get('/sinhvien/thoi-khoa-bieu')->assertDontSee('Nghỉ đột xuất');
    }

    public function test_wish_review_does_not_enrol_and_future_calendar_requires_registration(): void
    {
        $this->requireMysql();
        $next = Semester::where('is_active', false)->firstOrFail();
        $this->section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $wish = ['semester_id' => $next->id, 'course_id' => $this->section->course_id];
        $this->actingAs($this->student)->post('/sinhvien/nguyen-vong', $wish)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('study_requests', ['study_type' => 'improvement', 'student_id' => $this->student->student->id]);
        $this->actingAs($this->admin)->post('/admin/lop-nguyen-vong', $wish + [
            'section_code' => 'WEB.NV', 'date' => '2027-02-01', 'capacity' => 10] + $this->plan())->assertSessionHasNoErrors();
        $class = CourseSection::where('section_code', 'WEB.NV')->firstOrFail();
        $this->patch('/admin/lop-nguyen-vong/'.DB::table('study_requests')->value('id'),
            ['decision' => 'opened', 'section_id' => $class->id])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('enrollments', ['section_id' => $class->id]);
        $this->delete('/admin/lop-hoc-phan/'.$class->id)->assertSessionHasErrors('delete');
        $this->assertStringContainsString('nguyện vọng', session('errors')->first('delete'));
        $this->assertDatabaseHas('section_sessions', ['section_id' => $class->id, 'session_no' => 0]);
        $url = '/sinhvien/thoi-khoa-bieu?view=term&semester_id='.$next->id;
        $this->actingAs($this->student)->get($url)->assertDontSee('WEB.NV');
        DB::table('registration_periods')->insert(['semester_id' => $next->id, 'period_name' => 'Đợt bổ sung',
            'start_date' => '2026-11-16', 'end_date' => '2026-11-25', 'status' => 'Đang mở']);
        $this->post('/sinhvien/dang-ky/'.$class->id)->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->get($url)->assertSee('WEB.NV')->assertSee('Thi cuối kỳ');
        $this->assertDatabaseHas('enrollments', ['section_id' => $class->id, 'study_type' => 'improvement']);
        DB::statement('CALL edu_set_rate(?, ?, ?)', [$next->academic_year, 550000, $this->admin->id]);
        $this->get('/sinhvien/hoc-phi?semester_id='.$next->id)->assertOk()->assertSee('WEB.NV')
            ->assertSee('Cải thiện')->assertSee('×2')->assertSee('3.300.000 đ');
        $this->delete('/sinhvien/dang-ky/'.$class->id)->assertSessionHasNoErrors();
        $this->get($url)->assertDontSee('WEB.NV');
    }

    public function test_study_options_require_passing_both_total_and_exam(): void
    {
        $this->requireMysql();
        $this->section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $grade = $this->student->student->grades()->where('section_id', $this->section->id)->firstOrFail();
        foreach ([[5.8, 3, 'retake'], [3.99, 4, 'retake'], [4, 4, 'improvement']] as [$total,$exam,$type]) {
            $grade->update(['final_score' => $total, 'final_exam_score' => $exam]);
            $this->assertDatabaseHas('v_study_options', ['grade_id' => $grade->id, 'study_type' => $type]);
        }
    }

    public function test_exam_blocks_overlapping_lesson_but_allows_adjacent_slot(): void
    {
        $this->requireMysql();
        $target = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $target->enrollments()->delete();
        $target->grades()->delete();
        $target->update(['current_enrollment' => 0]);
        $student = User::where('role', 'sinh_vien')->whereKeyNot($this->student->id)->firstOrFail();
        $student->student->enrollments()->create(['section_id' => $this->section->id, 'status' => 'Đã đăng ký']);
        DB::table('course_sections')->where('id', $this->section->id)->update(['session_count' => 1]);
        DB::table('section_sessions')->insert(['section_id' => $this->section->id, 'session_no' => 1, 'room' => 'A101', 'starts_at' => '2026-11-16 08:00:00', 'ends_at' => '2026-11-16 10:00:00', 'updated_by' => $this->admin->id]);
        $slot = ['starts_at' => '2026-11-23 08:00:00', 'ends_at' => '2026-11-23 10:00:00', 'updated_by' => $this->admin->id];
        DB::table('section_sessions')->insert([
            ['section_id' => $this->section->id, 'session_no' => 0, 'room' => 'A101'] + $slot,
            ['section_id' => $target->id, 'session_no' => 1, 'room' => 'B102'] + $slot,
        ]);
        $url = route('sinhvien.dangky.store', $target);
        $this->actingAs($student)->postJson($url)->assertUnprocessable()->assertJsonValidationErrors('lich_hoc');
        $this->assertDatabaseMissing('enrollments', ['student_id' => $student->student->id, 'section_id' => $target->id]);
        $this->assertSame(0, $target->fresh()->current_enrollment);
        DB::table('section_sessions')->where('section_id', $target->id)->update(['starts_at' => '2026-11-23 10:00:00', 'ends_at' => '2026-11-23 12:00:00']);
        $this->postJson($url)->assertOk();
        $this->assertSame(1, $target->fresh()->current_enrollment);
        $this->assertDatabaseHas('section_sessions', ['section_id' => $this->section->id, 'session_no' => 0, 'status' => 'scheduled']);
    }
}
