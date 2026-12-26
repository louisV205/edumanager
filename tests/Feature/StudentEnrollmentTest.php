<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\RegistrationPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class StudentEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-18 10:00', 'Asia/Ho_Chi_Minh'));
        $this->seed();
        DB::table('registration_gate')->where('id', 1)->update(['is_open' => true]);
        RegistrationPeriod::query()->update([
            'start_date' => '2026-11-18 08:00:00',
            'end_date' => '2026-11-25 23:59:00',
            'status' => 'ĐANG MỞ',
        ]);
    }

    public function test_registration_opens_at_start_and_closes_at_the_exact_end_time(): void
    {
        RegistrationPeriod::query()->update(['end_date' => '2026-11-18 18:00:00']);
        $this->actingAs(User::whereUsername('22A10002')->firstOrFail());
        $section = CourseSection::whereSectionCode('WEB302.01')->firstOrFail();
        $url = route('sinhvien.dangky.store', $section);
        foreach (['07:59:59', '08:00:00', '17:59:59', '18:00:00', '18:00:01'] as $time) {
            $this->travelTo(Carbon::parse('2026-11-18 '.$time, 'Asia/Ho_Chi_Minh'));
            if (in_array($time, ['08:00:00', '17:59:59'], true)) {
                $this->postJson($url)->assertOk();
                $this->deleteJson(route('sinhvien.dangky.destroy', $section))->assertOk();
            } else {
                $this->postJson($url)->assertUnprocessable();
            }
            $this->assertSame(1, $section->fresh()->current_enrollment);
        }
    }

    public function test_registration_and_cancellation_update_the_students_schedule_and_class_count(): void
    {
        $first = User::where('username', '22A10001')->firstOrFail();
        $second = User::where('username', '22A10002')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $week = route('sinhvien.thoikhoabieu', ['semester_id' => $section->semester_id, 'week' => '2026-11-16']);
        $registration = route('sinhvien.dangky', ['semester_id' => $section->semester_id]);
        $schedule = route('sinhvien.thoikhoabieu', ['semester_id' => $section->semester_id, 'section_id' => $section->id]);

        $this->actingAs($second)->get($registration)->assertOk()->assertSee('22A10002')->assertSee('ĐANG MỞ');
        $this->get($week)->assertOk()->assertDontSee('WEB302.01');
        $this->deleteJson(route('sinhvien.dangky.destroy', $section))->assertUnprocessable();

        $this->post(route('sinhvien.dangky.store', $section))->assertRedirect($registration)
            ->assertSessionHas('success')->assertSessionHas('registered_schedule_url', $schedule);
        $this->get($registration)->assertOk()->assertSee('Xem lịch của lớp vừa đăng ký')
            ->assertSee('href="'.e($schedule).'"', false);
        $this->get($schedule)->assertOk()->assertViewHas('sectionId', $section->id)
            ->assertViewHas('semester', fn ($semester) => $semester->id === $section->semester_id)
            ->assertSee('WEB302.01');
        $this->assertSame(2, $section->fresh()->current_enrollment);
        $this->get($week)->assertOk()->assertSee('WEB302.01')->assertSee('Phòng A203');

        $this->delete(route('sinhvien.dangky.destroy', $section))->assertRedirect($registration)
            ->assertSessionHas('success')->assertSessionMissing('registered_schedule_url');
        $this->get($registration)->assertOk()->assertDontSee('Xem lịch của lớp vừa đăng ký');
        $this->assertSame(1, $section->fresh()->current_enrollment);
        $enrollment = $second->student->enrollments()->where('section_id', $section->id)->firstOrFail();
        $this->assertSame(Enrollment::CANCELED, $enrollment->status);
        $this->assertNotNull($enrollment->canceled_at);
        $this->deleteJson(route('sinhvien.dangky.destroy', $section))->assertUnprocessable();
        $this->assertSame(1, $section->fresh()->current_enrollment);
        $this->get($week)->assertOk()->assertDontSee('WEB302.01');

        $this->travel(1)->minute();
        $this->postJson(route('sinhvien.dangky.store', $section))->assertOk();
        $this->assertNotEquals($enrollment->registered_at, $enrollment->fresh()->registered_at);
        $this->assertSame(2, $section->fresh()->current_enrollment);
        $this->get($week)->assertOk()->assertSee('WEB302.01');
        $this->assertSame(Enrollment::REGISTERED, $enrollment->fresh()->status);
        $this->assertNull($enrollment->fresh()->canceled_at);
        $this->assertSame(1, $second->student->enrollments()->where('section_id', $section->id)->count());

        $this->actingAs($first)->get($week)->assertOk()->assertSee('WEB302.01')->assertSee('22A10001');
    }

    public function test_closed_or_out_of_time_periods_reject_registration_and_cancellation(): void
    {
        $student = User::where('username', '22A10001')->firstOrFail();
        $newSection = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $savedSection = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $this->actingAs($student);

        $this->travelTo(Carbon::parse('2026-11-18 07:59', 'Asia/Ho_Chi_Minh'));
        $this->postJson(route('sinhvien.dangky.store', $newSection))->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
        $this->travelTo(Carbon::parse('2026-11-26 00:00', 'Asia/Ho_Chi_Minh'));
        $this->deleteJson(route('sinhvien.dangky.destroy', $savedSection))->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
        $this->travelTo(Carbon::parse('2026-11-18 10:00', 'Asia/Ho_Chi_Minh'));
        RegistrationPeriod::query()->update(['status' => 'Đã đóng']);
        $this->postJson(route('sinhvien.dangky.store', $newSection))->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->student->id, 'section_id' => $savedSection->id, 'status' => Enrollment::REGISTERED,
        ]);
    }

    public function test_registration_rejects_duplicates_full_classes_and_unopened_classes(): void
    {
        $first = User::where('username', '22A10001')->firstOrFail();
        $second = User::where('username', '22A10002')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $this->actingAs($first)->postJson(route('sinhvien.dangky.store', $section))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', 'Bạn đã đăng ký lớp học phần này.');

        $section->update(['capacity' => 1, 'current_enrollment' => 0]);
        $this->actingAs($second)->postJson(route('sinhvien.dangky.store', $section))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', 'Lớp học phần đã đủ sĩ số.');
        $section->update(['status' => 'Sắp mở']);
        $this->postJson(route('sinhvien.dangky.store', $section))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', 'Lớp học phần này chưa mở đăng ký.');
        $this->assertDatabaseMissing('enrollments', ['student_id' => $second->student->id, 'section_id' => $section->id]);
    }

    public function test_overlapping_classes_are_rejected_but_adjacent_classes_are_allowed(): void
    {
        $student = User::where('username', '22A10002')->firstOrFail();
        $first = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $second = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $slot = $first->schedules()->firstOrFail();
        $this->actingAs($student)->postJson(route('sinhvien.dangky.store', $first))->assertOk();

        $second->schedules()->update(['day_of_week' => $slot->day_of_week, 'start_time' => '08:00', 'end_time' => '10:00']);
        $this->postJson(route('sinhvien.dangky.store', $second))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', "Lịch học trùng với lớp {$first->section_code}.");
        $this->assertDatabaseMissing('enrollments', ['student_id' => $student->student->id, 'section_id' => $second->id]);

        $second->schedules()->update(['start_time' => $slot->end_time, 'end_time' => '11:00']);
        $this->postJson(route('sinhvien.dangky.store', $second))->assertOk();
    }

    public function test_global_gate_blocks_registration_and_cancellation_during_an_open_period(): void
    {
        $student = User::where('username', '22A10001')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        DB::table('registration_gate')->where('id', 1)->update(['is_open' => false]);

        $this->actingAs($student)->deleteJson(route('sinhvien.dangky.destroy', $section))
            ->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
        $this->actingAs(User::where('username', '22A10002')->firstOrFail())
            ->postJson(route('sinhvien.dangky.store', $section))
            ->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
    }

    public function test_registration_rejects_another_section_of_the_same_course_and_credit_overflow(): void
    {
        $student = User::where('username', '22A10002')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $otherGroup = $section->replicate()->fill(['section_code' => 'WEB302.99', 'current_enrollment' => 0]);
        $otherGroup->save();

        $this->actingAs($student)->postJson(route('sinhvien.dangky.store', $section))->assertOk();
        $this->postJson(route('sinhvien.dangky.store', $otherGroup))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', 'Bạn đã đăng ký một lớp khác của môn này.');

        RegistrationPeriod::where('semester_id', $section->semester_id)->update(['max_credits' => $section->course->credits]);
        $otherCourse = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $this->postJson(route('sinhvien.dangky.store', $otherCourse))
            ->assertUnprocessable()->assertJsonPath('errors.hoc_phan.0', "Đăng ký sẽ vượt quá {$section->course->credits} tín chỉ.");
    }

    public function test_prerequisite_requires_the_students_own_published_passing_grade(): void
    {
        $student = User::where('username', '22A10001')->firstOrFail();
        $previousClass = CourseSection::whereHas('grades', fn ($grades) => $grades
            ->complete()->where('student_id', $student->student->id)->where('final_score', '>=', 4))->firstOrFail();
        $target = CourseSection::where('section_code', 'WEB302.01')->firstOrFail()->replicate();
        $target->fill(['section_code' => 'NEW-SECTION', 'current_enrollment' => 0]);
        $course = $target->course->replicate()->fill(['course_code' => 'NEW-COURSE']);
        $course->save();
        $course->prerequisites()->attach($previousClass->course_id);
        $target->course()->associate($course);
        $target->save();
        $previousClass->update(['grade_status' => 'Đã hoàn tất']);

        $this->actingAs($student)->postJson(route('sinhvien.dangky.store', $target))
            ->assertUnprocessable()->assertJsonValidationErrors('hoc_phan');
        $previousClass->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $this->postJson(route('sinhvien.dangky.store', $target))->assertOk();
    }

    public function test_admin_open_period_applies_its_credit_limit_and_end_time_to_student_enrollment(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $student = User::where('username', '22A10002')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $secondSection = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $registration = route('sinhvien.dangky.store', $section);
        $cancellation = route('sinhvien.dangky.destroy', $section);
        $this->travelTo(Carbon::parse('2026-12-12 07:59:59', 'Asia/Ho_Chi_Minh'));

        $this->actingAs($admin)->patchJson(route('admin.periods.gate'), ['is_open' => false])->assertOk();
        $periodId = $this->postJson(route('admin.periods.store'), [
            'period_name' => 'Đợt kiểm thử liên thông',
            'semester_id' => $section->semester_id,
            'start_date' => '2026-12-12T08:00',
            'end_date' => '2026-12-12T18:00',
            'status' => RegistrationPeriod::OPEN,
            'min_credits' => 1,
            'max_credits' => $section->course->credits,
        ])->assertCreated()->assertJsonPath('data.availability', 'Chưa mở')->json('data.id');
        $this->actingAs($student)->postJson($registration)->assertUnprocessable();

        $this->travelTo(Carbon::parse('2026-12-12 08:00:00', 'Asia/Ho_Chi_Minh'));
        $this->postJson($registration)->assertUnprocessable();
        $periodUrl = route('admin.periods.show', $periodId);
        $this->actingAs($admin)->getJson($periodUrl)->assertJsonPath('data.availability', 'Cổng đang đóng');
        $this->patchJson(route('admin.periods.gate'), ['is_open' => true])->assertOk();
        $this->getJson($periodUrl)->assertJsonPath('data.availability', 'Đang nhận đăng ký')
            ->assertJsonPath('data.accepting_registrations', true);

        $this->actingAs($student)->get(route('sinhvien.dangky'))->assertOk()->assertSee('Mục tiêu tối thiểu: 1 tín chỉ');
        $this->postJson($registration)->assertOk();
        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->student->id, 'section_id' => $section->id, 'registration_period_id' => $periodId,
        ]);
        $this->postJson(route('sinhvien.dangky.store', $secondSection))->assertUnprocessable()
            ->assertJsonPath('errors.hoc_phan.0', "Đăng ký sẽ vượt quá {$section->course->credits} tín chỉ.");
        $this->deleteJson($cancellation)->assertOk();
        $this->postJson($registration)->assertOk();

        $this->travelTo(Carbon::parse('2026-12-12 18:00:00', 'Asia/Ho_Chi_Minh'));
        $this->actingAs($admin)->getJson($periodUrl)->assertJsonPath('data.availability', 'Hết hạn')
            ->assertJsonPath('data.accepting_registrations', false);
        $this->actingAs($student)->deleteJson($cancellation)->assertUnprocessable();
        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->student->id, 'section_id' => $section->id, 'status' => Enrollment::REGISTERED,
        ]);
    }

    public function test_stopping_a_course_hides_it_and_blocks_new_enrollments_but_keeps_existing_ones(): void
    {
        $student = User::where('username', '22A10002')->firstOrFail();
        $existingStudent = User::where('username', '22A10001')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->grades()->delete();
        $course = $section->course;
        $values = $course->only(['course_code', 'course_name', 'credits', 'course_type', 'department']);
        $this->actingAs($admin)->patchJson(route('admin.courses.update', $course), $values + ['status' => 'Ngừng sử dụng'])
            ->assertOk();

        $this->actingAs($student)->get(route('sinhvien.dangky', ['q' => $section->section_code]))->assertOk()
            ->assertViewHas('sections', fn ($sections) => $sections->isEmpty());
        $this->postJson(route('sinhvien.dangky.store', $section))->assertUnprocessable()
            ->assertJsonPath('errors.hoc_phan.0', 'Môn học này đã ngừng sử dụng.');
        $this->assertDatabaseMissing('enrollments', ['student_id' => $student->student->id, 'section_id' => $section->id]);

        $this->actingAs($existingStudent)->get(route('sinhvien.thoikhoabieu', ['week' => '2026-11-16']))->assertOk()
            ->assertSee($section->section_code);
        $this->deleteJson(route('sinhvien.dangky.destroy', $section))->assertOk();
    }

    public function test_failure_while_updating_the_section_rolls_back_the_registration(): void
    {
        $student = User::where('username', '22A10002')->firstOrFail();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        CourseSection::updating(function (CourseSection $item) use ($section) {
            if ($item->is($section)) {
                throw new PDOException('Simulated storage failure');
            }
        });

        $this->actingAs($student)->post(route('sinhvien.dangky.store', $section))
            ->assertSessionHas('error')->assertSessionMissing('success')->assertSessionMissing('registered_schedule_url');
        $this->assertDatabaseMissing('enrollments', ['student_id' => $student->student->id, 'section_id' => $section->id]);
        $this->assertSame($section->current_enrollment, $section->fresh()->current_enrollment);
    }

    public function test_cancel_failure_rolls_back_and_retry_repairs_a_stale_count(): void
    {
        $user = User::where('role', 'sinh_vien')->whereDoesntHave('student.enrollments')->firstOrFail();
        $section = CourseSection::whereSectionCode('WEB302.01')->firstOrFail();
        $this->actingAs($user)->postJson(route('sinhvien.dangky.store', $section))->assertOk();
        $section->update(['current_enrollment' => 17]);
        $fail = true;
        CourseSection::updating(static function (CourseSection $item) use ($section, &$fail): void {
            if ($item->is($section) && $fail) {
                $fail = false;
                throw new PDOException('Simulated cancellation failure');
            }
        });
        $url = route('sinhvien.dangky.destroy', $section);
        $this->delete($url)->assertSessionHas('error');
        $this->assertSame(2, $section->enrollments()->registered()->count());
        $this->assertSame(17, $section->fresh()->current_enrollment);
        $this->deleteJson($url)->assertOk();
        $this->assertSame(1, $section->enrollments()->registered()->count());
        $this->assertSame(1, $section->fresh()->current_enrollment);
    }
}
