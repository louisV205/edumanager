<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AcademicWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_on_leave_or_with_grades_cannot_change_enrollment(): void
    {
        $this->seed();
        DB::table('registration_gate')->where('id', 1)->update(['is_open' => true]);
        $now = now('Asia/Ho_Chi_Minh');
        RegistrationPeriod::query()->update(['start_date' => $now->copy()->subDay(), 'end_date' => $now->addDay(), 'status' => 'Đang mở']);
        $student = User::whereUsername('22A10001')->firstOrFail();
        $section = CourseSection::whereSectionCode('WEB302.01')->firstOrFail();
        $this->actingAs($student)->deleteJson(route('sinhvien.dangky.destroy', $section))->assertUnprocessable();
        $this->assertDatabaseHas('enrollments', ['section_id' => $section->id, 'student_id' => $student->student->id, 'status' => 'Đã đăng ký']);
        $second = User::whereUsername('22A10002')->firstOrFail();
        $second->student->update(['status' => 'Bảo lưu']);
        $this->actingAs($second)->postJson(route('sinhvien.dangky.store', $section))->assertUnprocessable();
        $this->get('/sinhvien/dang-ky')->assertSee('chỉ được xem');
        $this->assertDatabaseMissing('enrollments', ['section_id' => $section->id, 'student_id' => $second->student->id]);
    }

    public function test_admin_cannot_change_credits_or_remove_academic_history(): void
    {
        $this->seed();
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $section = CourseSection::whereSectionCode('WEB302.01')->firstOrFail();
        $course = $section->course;
        $data = $course->only('course_code', 'course_name', 'status');
        $this->patchJson(route('admin.courses.update', $course), $data + ['credits' => $course->credits + 1])
            ->assertUnprocessable()->assertJsonValidationErrors('credits');
        $this->assertSame($course->credits, $course->fresh()->credits);

        $section->grades()->delete();
        $section->enrollments()->update(['status' => 'Đã hủy']);
        $this->delete(route('admin.lophocphan.destroy', $section))->assertSessionHasErrors('delete');
        $this->assertModelExists($section);
    }

    public function test_admin_cannot_double_book_an_enrolled_student(): void
    {
        $this->seed();
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $section = CourseSection::whereSectionCode('WEB302.01')->firstOrFail();
        $this->post(route('admin.lophocphan.assign', $section), [
            'lecturer_id' => $section->lecturer_id,
            'schedule_text' => 'Thứ Tư · Tiết 4–6',
            'room' => 'Phòng mới',
        ])->assertSessionHasErrors('schedule');
        $this->assertDatabaseHas('section_schedules', ['section_id' => $section->id, 'day_of_week' => 3, 'room' => 'Phòng A203']);
    }

    public function test_course_prerequisites_allow_valid_codes_and_reject_cycles(): void
    {
        $this->seed();
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $fields = ['course_name' => 'Môn thử', 'credits' => 3, 'department' => 'Khoa Toán', 'status' => Course::ACTIVE];
        $this->postJson(route('admin.courses.store'), ['course_code' => 'QA01'] + $fields)->assertCreated();
        $this->postJson(route('admin.courses.store'), ['course_code' => 'QA02', 'prerequisites' => 'qa01'] + $fields)
            ->assertCreated()->assertJsonPath('data.prerequisites', 'QA01')->assertJsonPath('data.department', 'Khoa Toán');
        $first = Course::whereCourseCode('QA01')->firstOrFail();
        foreach (['QA01', 'QA02', 'UNKNOWN'] as $code) {
            $this->patchJson(route('admin.courses.update', $first), ['course_code' => 'QA01', 'prerequisites' => $code] + $fields)
                ->assertUnprocessable()->assertJsonValidationErrors('prerequisites');
        }
        $this->assertCount(0, $first->prerequisites);
    }

    public function test_periods_can_touch_but_must_not_overlap(): void
    {
        $this->seed();
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $data = [
            'semester_id' => RegistrationPeriod::firstOrFail()->semester_id, 'period_name' => 'Đợt 1',
            'start_date' => '2028-01-01T09:00', 'end_date' => '2028-01-03T09:00', 'status' => RegistrationPeriod::OPEN,
        ];
        $this->postJson(route('admin.periods.store'), $data)->assertCreated();
        $data['period_name'] = 'Đợt 2';
        $data['end_date'] = '2028-01-05T09:00';
        $this->postJson(route('admin.periods.store'), $data)->assertUnprocessable()->assertJsonValidationErrors('start_date');
        $data['start_date'] = '2028-01-03T09:00';
        $this->postJson(route('admin.periods.store'), $data)->assertCreated();
    }

    public function test_switching_semester_stops_registration_for_the_previous_one(): void
    {
        $this->seed();
        $old = Semester::where('is_active', true)->firstOrFail();
        $period = $old->registrationPeriods()->firstOrFail();
        DB::table('registration_gate')->where('id', 1)->update(['is_open' => true]);
        $now = now('Asia/Ho_Chi_Minh');
        $period->update(['status' => RegistrationPeriod::OPEN, 'start_date' => $now->copy()->subDay(), 'end_date' => $now->addDay()]);
        $this->assertTrue($period->isOpen());

        $this->actingAs(User::whereRole('admin')->firstOrFail())->post(route('admin.hocky.store'), [
            'semester_code' => 'HK1-2028-2029', 'semester_full_name' => 'Học kỳ 1 · Năm học 2028–2029',
            'start_date' => '2028-09-01', 'end_date' => '2029-01-15', 'status' => 'Đang diễn ra',
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, Semester::where('is_active', true)->count());
        $this->assertSame('Đã kết thúc', $old->fresh()->status);
        $this->assertFalse($period->fresh()->isOpen());
        $this->getJson('/api/admin/dashboard?semester_id='.$old->id)->assertJsonPath('registration.accepting', false);
        $this->actingAs(User::whereUsername('22A10002')->firstOrFail())
            ->get('/sinhvien/dang-ky?semester_id='.$old->id)->assertOk()->assertViewHas('period', null);
        $this->postJson(route('sinhvien.dangky.store', $old->sections()->firstOrFail()))->assertUnprocessable();
    }
}
