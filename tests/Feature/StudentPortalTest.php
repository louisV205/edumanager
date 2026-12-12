<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use PDOException;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_student_routes_require_an_active_student_account_with_a_profile(): void
    {
        $url = route('sinhvien.dashboard');
        $this->get($url)->assertRedirect(route('login'));

        foreach (['admin', 'giang_vien'] as $role) {
            $user = User::where('role', $role)->firstOrFail();
            $this->actingAs($user)->get($url)->assertForbidden();
            $this->postJson(route('sinhvien.dangky.store', 999))->assertForbidden();
        }

        $student = $this->student();
        $student->update(['is_active' => false]);
        $this->actingAs($student)->get($url)->assertForbidden();

        $unlinked = User::factory()->create(['username' => 'student-unlinked', 'role' => 'sinh_vien', 'is_active' => true]);
        $this->actingAs($unlinked)->get($url)->assertForbidden();

        $this->actingAs($this->student('22A10002'))->get($url)->assertOk()->assertSee('Lê Minh Tú')
            ->assertDontSee($this->student()->student->fullname)->assertDontSee('Tình trạng học phí');
    }

    public function test_student_can_update_only_own_contact_fields_with_validation(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $profile = route('sinhvien.hoso');
        $update = route('sinhvien.hoso.update');

        $this->actingAs($student)->get($profile)->assertOk()->assertSee($student->email)->assertDontSee($other->email);
        $this->from($profile)->post($update, ['email' => $other->email, 'phone' => 'không hợp lệ'])
            ->assertRedirect($profile)->assertSessionHasErrors(['email', 'phone']);

        $this->post($update, [
            'user_id' => $other->id,
            'email' => 'sinhvien@example.com',
            'phone' => '0901100200',
            'address' => 'Hà Nội',
            'fullname' => 'Không đổi',
            'role' => 'admin',
        ])->assertRedirect($profile)->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $student->id, 'email' => 'sinhvien@example.com', 'role' => 'sinh_vien']);
        $this->assertDatabaseHas('users', ['id' => $other->id, 'email' => $other->email]);
        $this->get($profile)->assertOk()->assertSee('0901100200')->assertSee($student->student->fullname)->assertDontSee('Không đổi');
    }

    public function test_failed_profile_save_keeps_the_old_contact_and_shows_an_error(): void
    {
        $student = $this->student();
        $originalEmail = $student->email;
        User::updating(function (User $user) use ($student): void {
            if ($user->is($student)) {
                throw new PDOException('Simulated contact storage failure');
            }
        });

        $this->actingAs($student)->from(route('sinhvien.hoso'))
            ->post(route('sinhvien.hoso.update'), ['email' => 'changed@example.com'])
            ->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame($originalEmail, $student->fresh()->email);
    }

    public function test_only_complete_published_grades_for_the_signed_in_student_are_visible(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $grade = $student->student->grades()->where('section_id', $section->id)->firstOrFail();
        $grade->update(['attendance_score' => 8.2, 'midterm_score' => 7.4, 'final_exam_score' => 9.6, 'final_score' => 8.8]);
        $url = route('sinhvien.ketqua', ['semester_id' => $section->semester_id]);

        $this->actingAs($student)->get($url)->assertOk()->assertSee('Chưa công bố')->assertDontSee('8,80');
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $this->get($url)->assertOk()->assertSee('8,80');
        $this->actingAs($other)->get($url)->assertOk()->assertDontSee('8,80');

        $grade->update(['final_exam_score' => null]);
        $this->actingAs($student)->get($url)->assertOk()->assertDontSee('8,80');
    }

    public function test_student_downloads_only_own_published_grades_and_filtered_weekly_schedule(): void
    {
        $student = $this->student();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $section->course->update(['course_name' => '=Tên kiểm thử']);
        $request = ['semester_id' => $section->semester_id, 'export' => 'csv'];
        $url = route('sinhvien.ketqua', $request + ['q' => $section->section_code]);

        $grades = $this->actingAs($student)->get($url)->assertOk()->assertDownload('bang-diem.csv');
        $this->assertStringContainsString($section->section_code, $grades->streamedContent());
        $this->assertStringContainsString("'=Tên kiểm thử", $grades->streamedContent());
        $this->assertStringNotContainsString('DBI202.02', $grades->streamedContent());
        $other = $this->actingAs($this->student('22A10002'))->get($url)->assertOk();
        $this->assertStringNotContainsString($section->section_code, $other->streamedContent());

        $section->update(['grade_status' => 'Đang nhập']);
        $unpublished = $this->actingAs($student)->get($url)->assertOk();
        $this->assertStringNotContainsString($section->section_code, $unpublished->streamedContent());

        $schedule = $this->get(route('sinhvien.thoikhoabieu', $request + [
            'week' => '2026-11-16', 'section_id' => $section->id,
        ]))->assertOk()->assertDownload('thoi-khoa-bieu-2026-11-16.csv');
        $this->assertStringContainsString('WEB302.01', $schedule->streamedContent());
        $this->assertStringContainsString('Phòng A203', $schedule->streamedContent());
        $this->assertStringNotContainsString('DBI202.02', $schedule->streamedContent());
    }

    public function test_dashboard_includes_next_week_classes_and_excludes_classes_after_term_end(): void
    {
        $student = $this->student();
        $this->actingAs($student);
        $this->travelTo(Carbon::parse('2026-11-22 21:00', 'Asia/Ho_Chi_Minh'));
        $this->get(route('sinhvien.dashboard'))->assertOk()
            ->assertViewHas('events', fn ($events) => $events->isNotEmpty()
                && $events->every(fn ($event) => $event['start']->toDateString() >= '2026-11-23'));

        $this->travelTo(Carbon::parse('2027-01-16 00:00', 'Asia/Ho_Chi_Minh'));
        $this->get(route('sinhvien.dashboard'))->assertOk()->assertViewHas('events', fn ($events) => $events->isEmpty());
    }

    public function test_student_inbox_filters_recipients_and_keeps_read_state_after_login(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $student->update(['password' => Hash::make('student-test-password')]);
        $notice = $student->notifications()->wherePivot('is_read', false)->firstOrFail();
        $notice->update(['published_at' => now()->subMinute()]);
        $future = Notification::findOrFail($notice->id)->replicate()->fill([
            'title' => 'Thông báo chưa đến giờ',
            'published_at' => now()->addDay(),
        ]);
        $future->save();
        $student->notifications()->attach($future);

        $inbox = route('sinhvien.thongbao');
        $read = route('sinhvien.thongbao.read', $notice->id);
        $this->actingAs($other)->get($inbox)->assertOk()->assertDontSee($notice->title);
        $this->get(route('sinhvien.thongbao', ['id' => $notice->id]))->assertNotFound();
        $this->post($read)->assertNotFound();

        $this->actingAs($student)->get($inbox)->assertOk()->assertSee($notice->title)->assertDontSee($future->title);
        $this->post($read)->assertRedirect()->assertSessionHas('success');
        $readAt = $student->notifications()->findOrFail($notice->id)->pivot->read_at;
        $this->assertNotNull($readAt);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get($inbox)->assertRedirect(route('login'));
        $this->post(route('login.post'), ['login' => $student->username, 'password' => 'student-test-password'])
            ->assertRedirect(route('sinhvien.dashboard'));
        $this->get(route('sinhvien.thongbao', ['tab' => 'read']))->assertOk()->assertSee($notice->title);
        $this->post(route('sinhvien.thongbao.readall'))->assertRedirect()->assertSessionHas('success');
        $this->assertSame($readAt, $student->notifications()->findOrFail($notice->id)->pivot->read_at);
        $this->assertDatabaseHas('notification_recipients', [
            'notification_id' => $future->id,
            'user_id' => $student->id,
            'is_read' => false,
        ]);
    }

    private function student(string $username = '22A10001'): User
    {
        return User::where('username', $username)->firstOrFail();
    }
}
