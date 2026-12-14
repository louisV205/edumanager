<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortalHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_archiving_is_private_and_preserves_the_read_state(): void
    {
        $admin = User::whereRole('admin')->firstOrFail();
        $data = ['title' => 'Tin chung thử lưu trữ', 'content' => 'Lịch cuối học kỳ', 'scope' => 'Toàn trường', 'status' => 'Đã thông báo'];
        $this->actingAs($admin)->post('/admin/thong-bao', $data)->assertSessionHasNoErrors();
        $id = Notification::whereTitle($data['title'])->sole()->id;
        foreach (['sinhvien' => '22A10001', 'giang-vien' => 'GV00128'] as $prefix => $login) {
            $user = User::whereUsername($login)->sole();
            $url = "/$prefix/thong-bao";
            $path = "$url/luu-tru/$id";
            $this->actingAs($user)->post($path, ['archive' => 1])->assertSessionHas('success');
            $this->get($url)->assertOk()->assertDontSee($data['title']);
            $this->get($url.'?tab=archived')->assertOk()->assertSee($data['title'])->assertSee('Khôi phục');
            $this->post($url.'/doc-tat-ca')->assertSessionHasNoErrors();
            $this->assertDatabaseHas('notification_recipients', ['user_id' => $user->id, 'notification_id' => $id, 'is_read' => false]);
            $this->actingAs(User::whereUsername('22A10002')->sole())->get('/sinhvien/thong-bao')->assertSee($data['title']);
            $this->actingAs($user)->post($path, ['archive' => 0])->assertSessionHas('success');
            $this->get($url.'?tab=unread')->assertSee($data['title']);
        }
    }

    public function test_private_notices_cannot_be_archived_by_unrelated_accounts(): void
    {
        $admin = User::whereRole('admin')->firstOrFail();
        $this->actingAs($admin)->post('/admin/thong-bao', ['scope' => 'Giảng viên', 'title' => 'Chỉ giảng viên', 'content' => 'Thông tin', 'status' => 'Đã thông báo'])->assertSessionHasNoErrors();
        $notice = Notification::whereTitle('Chỉ giảng viên')->sole();
        $student = User::whereUsername('22A10001')->sole();
        $this->actingAs($student)->post('/sinhvien/thong-bao/luu-tru/'.$notice->id, ['archive' => 1])->assertNotFound();
        $this->assertDatabaseMissing('notification_recipients', ['notification_id' => $notice->id, 'user_id' => $student->id]);
    }

    public function test_roster_and_download_require_assignment(): void
    {
        $section = CourseSection::whereSectionCode('WEB302.01')->sole();
        $path = '/giang-vien/lop-hoc-phan/'.$section->id;
        $this->get($path)->assertRedirect(route('login'));
        $this->actingAs(User::whereUsername('22A10001')->sole())->get($path)->assertForbidden();
        $this->actingAs(User::whereUsername('GV00131')->sole())->get($path.'?export=csv')->assertNotFound();
        $this->actingAs($section->lecturer->user)->get($path)->assertOk()->assertSee('22A10001');
        $csv = $this->get($path.'?export=csv')->assertDownload()->streamedContent();
        $this->assertStringContainsString('22A10001', $csv);
        $this->assertStringNotContainsString('22A10002', $csv);
    }

    public function test_recovery_creates_a_new_draft_and_rejects_other_lecturers_and_locked_grades(): void
    {
        $section = CourseSection::whereSectionCode('WEB302.01')->sole();
        $student = $section->enrollments()->registered()->firstOrFail()->student_id;
        $this->actingAs($section->lecturer->user);
        foreach ([6, 9] as $score) {
            $this->post('/giang-vien/nhap-diem', ['action' => 'draft', 'section_code' => $section->section_code, 'grades' => [$student => ['midterm' => $score]]])->assertSessionHasNoErrors();
        }
        $path = '/giang-vien/nhap-diem/ban-nhap/'.DB::table('grade_versions')->min('id');
        $this->actingAs(User::whereUsername('GV00131')->sole())->post($path)->assertNotFound();
        $this->actingAs($section->lecturer->user)->post($path)->assertSessionHas('success');
        $this->assertDatabaseCount('grade_versions', 3);
        $this->assertDatabaseHas('grades', ['student_id' => $student, 'section_id' => $section->id, 'midterm_score' => 6, 'final_exam_score' => null]);
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $this->post($path)->assertSessionHasErrors('grades');
        $this->assertDatabaseCount('grade_versions', 3);
    }

    public function test_admin_contact_requires_current_password_and_cannot_change_role(): void
    {
        $user = User::whereRole('admin')->firstOrFail();
        $data = ['email' => 'office@example.test', 'phone' => '0911223344', 'role' => 'sinh_vien'];
        $this->actingAs($user)->patch('/admin/tai-khoan', $data + ['current_password' => 'invalid'])->assertSessionHasErrorsIn('contact', 'current_password');
        $this->assertNotSame($data['email'], $user->fresh()->email);
        $this->patch('/admin/tai-khoan', $data + ['current_password' => 'password'])->assertSessionHas('success');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'admin', 'email' => $data['email'], 'phone' => $data['phone']]);
    }

    public function test_admin_can_request_guidance_without_changing_a_password(): void
    {
        config(['mail.default' => 'array']);
        $user = User::whereUsername('22A10001')->sole();
        $path = '/api/admin/nguoi-dung/'.$user->id.'/huong-dan';
        $this->actingAs($user)->postJson($path)->assertForbidden();
        $this->actingAs(User::whereRole('admin')->firstOrFail())->postJson($path)->assertOk();
        $this->assertCount(1, Mail::mailer('array')->getSymfonyTransport()->messages());
        $this->assertSame($user->password, $user->fresh()->password);
        $user->update(['is_active' => false]);
        $this->postJson($path)->assertUnprocessable();
    }
}
