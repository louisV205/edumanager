<?php

namespace Tests\Feature;

use App\Models\AdminActivity;
use App\Models\Course;
use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use RuntimeException;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private const DASHBOARD = '/api/admin/dashboard';

    public function test_only_active_admins_can_read_dashboard_data(): void
    {
        $this->seed();
        $this->getJson(self::DASHBOARD)->assertUnauthorized();
        $this->get('/admin')->assertRedirect(route('login'));
        $this->actingAs(User::where('role', 'giang_vien')->firstOrFail());
        $this->getJson(self::DASHBOARD)->assertForbidden();
        $admin = User::where('role', 'admin')->firstOrFail();
        $admin->update(['is_active' => false]);
        $this->actingAs($admin)->getJson(self::DASHBOARD)->assertForbidden();
    }

    public function test_dashboard_uses_real_counts_and_selected_semester_and_has_an_empty_activity_state(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $semester = Semester::where('is_active', true)->firstOrFail();
        $other = Semester::whereKeyNot($semester->id)->firstOrFail();
        $this->getJson(self::DASHBOARD)->assertOk()->assertJsonPath('semester.id', $semester->id)
            ->assertJsonPath('counts.nguoi-dung', User::where('is_active', true)->count())
            ->assertJsonPath('counts.ho-so', Student::count())
            ->assertJsonPath('counts.mon-hoc', Course::count())
            ->assertJsonPath('counts.dot-dang-ky', $semester->registrationPeriods()->count())
            ->assertJsonPath('registration.gate_open', false)
            ->assertJsonPath('registration.accepting', false)
            ->assertJsonPath('activity', []);
        $this->get('/admin')->assertOk()->assertSee('Chưa có hoạt động được ghi nhận.');
        $this->getJson(self::DASHBOARD.'?semester_id='.$other->id)->assertOk()
            ->assertJsonPath('semester.id', $other->id)
            ->assertJsonPath('counts.dot-dang-ky', $other->registrationPeriods()->count());
        $this->getJson(self::DASHBOARD.'?semester_id=999999')->assertUnprocessable()->assertJsonValidationErrors('semester_id');
    }

    public function test_semester_labels_include_the_year_once_for_all_three_roles(): void
    {
        $this->seed();
        $semester = Semester::where('is_active', true)->sole();
        $this->assertSame('Học kỳ 1 · 2026–2027', $semester->displayName());
        $semester->update(['semester_name' => 'Học kỳ 1 · 2026–2027', 'academic_year' => '2026-2027']);

        $this->actingAs(User::where('role', 'admin')->firstOrFail())
            ->getJson(self::DASHBOARD)->assertOk()->assertJsonPath('semester.label', 'Học kỳ 1 · 2026–2027');
        $this->actingAs(User::whereUsername('GV00128')->sole())
            ->get('/giang-vien/lop-hoc-phan')->assertOk()->assertViewHas('semesterName', 'Học kỳ 1')
            ->assertViewHas('semesterBadge', 'Học kỳ 1 · 2026–2027');
        $this->actingAs(User::whereUsername('22A10001')->sole())
            ->get('/sinhvien/dashboard')->assertOk()->assertSee('Học kỳ 1 · 2026–2027')
            ->assertDontSee('2026–2027 · 2026');
    }

    public function test_dashboard_shows_registration_availability_only_for_the_selected_semester(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $period = RegistrationPeriod::firstOrFail();
        $another = Semester::whereKeyNot($period->semester_id)->firstOrFail();
        $this->travelTo(Carbon::parse('2026-11-20 09:00', 'Asia/Ho_Chi_Minh'));
        $this->patchJson('/api/admin/dot-dang-ky/cong', ['is_open' => true])->assertOk();

        $this->getJson(self::DASHBOARD.'?semester_id='.$period->semester_id)->assertOk()
            ->assertJsonPath('registration.gate_open', true)->assertJsonPath('registration.accepting', true)
            ->assertJsonPath('activity.0.event', 'admin.periods.open');
        $this->getJson(self::DASHBOARD.'?semester_id='.$another->id)->assertOk()
            ->assertJsonPath('registration.gate_open', true)->assertJsonPath('registration.accepting', false);
        $this->patchJson('/api/admin/dot-dang-ky/cong', ['is_open' => false])->assertOk();
        $this->getJson(self::DASHBOARD.'?semester_id='.$period->semester_id)->assertOk()
            ->assertJsonPath('registration.accepting', false)->assertJsonPath('activity.0.event', 'admin.periods.close');
    }

    public function test_only_successful_mutations_are_logged_with_actor_and_subject(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);
        $this->travelTo(Carbon::parse('2026-12-12 09:15', 'Asia/Ho_Chi_Minh'));

        $course = ['course_code' => 'DASH101', 'course_name' => 'Môn Dashboard', 'credits' => 3, 'status' => 'Đang sử dụng'];
        $id = $this->postJson('/api/admin/mon-hoc', $course)->assertCreated()->json('data.id');
        $this->postJson('/api/admin/mon-hoc', $course)->assertUnprocessable();
        $this->deleteJson('/api/admin/mon-hoc/'.$id)->assertOk();

        $this->getJson(self::DASHBOARD)->assertOk()->assertJsonCount(2, 'activity')
            ->assertJsonPath('activity.0.event', 'admin.courses.destroy')
            ->assertJsonPath('activity.0.subject', 'DASH101 · Môn Dashboard')
            ->assertJsonPath('activity.0.admin_name', $admin->name)
            ->assertJsonPath('activity.0.display_time', '12/12/2026 · 09:15')
            ->assertJsonPath('activity.1.event', 'admin.courses.store');
        $this->get('/admin')->assertOk()->assertSee('Xóa môn học')->assertSee('DASH101');
        $this->assertDatabaseMissing('courses', ['id' => $id]);
    }

    public function test_database_write_rolls_back_if_activity_cannot_be_saved(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        AdminActivity::creating(fn () => throw new RuntimeException('Simulated activity failure.'));
        try {
            $this->postJson('/api/admin/mon-hoc', [
                'course_code' => 'DASH-ROLLBACK', 'course_name' => 'Môn kiểm thử', 'credits' => 3, 'status' => 'Đang sử dụng',
            ])->assertServerError();
        } finally {
            AdminActivity::flushEventListeners();
        }

        $this->assertDatabaseMissing('courses', ['course_code' => 'DASH-ROLLBACK']);
        $this->assertDatabaseCount('admin_activities', 0);
    }
}
