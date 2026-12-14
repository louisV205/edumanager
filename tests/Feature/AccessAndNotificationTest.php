<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AccessAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_active_accounts_in_the_correct_role_can_enter(): void
    {
        $this->seed();
        $this->get('/giang-vien/dashboard')->assertRedirect(route('login'));
        $this->post('/admin/hoc-ky')->assertRedirect(route('login'));
        $this->actingAs(User::whereRole('sinh_vien')->firstOrFail());
        $this->post('/giang-vien/nhap-diem')->assertForbidden();
        $this->post('/admin/thong-bao')->assertForbidden();
        $this->get('/admin/lop-hoc-phan')->assertForbidden();
        $unlinked = User::factory()->create(['role' => 'giang_vien', 'username' => 'gv.no.profile', 'is_active' => true]);
        $this->actingAs($unlinked)->get('/giang-vien/ho-so')->assertForbidden();
        $lecturer = User::whereUsername('GV00128')->firstOrFail();
        $lecturer->update(['is_active' => false]);
        $this->actingAs($lecturer)->get('/giang-vien/dashboard')->assertForbidden();
    }

    public function test_admin_can_edit_an_existing_dotted_username_and_open_own_profile(): void
    {
        $this->seed();
        $admin = User::whereRole('admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin/tai-khoan')->assertOk()->assertSee($admin->email)->assertSee('Đổi mật khẩu');
        $user = User::whereRole('sinh_vien')->firstOrFail();
        $user->update(['username' => 'sv.tran.linh']);
        $this->patchJson('/api/admin/nguoi-dung/'.$user->id, $user->only('username', 'role', 'email', 'is_active') + [
            'name' => 'Trần Thị Linh',
        ])->assertOk();
        $this->assertSame('Trần Thị Linh', $user->student->fullname);
    }

    public function test_publishing_reaches_both_inboxes_and_keeps_read_receipts(): void
    {
        $this->seed();
        $admin = User::whereRole('admin')->firstOrFail();
        $sv = User::whereRole('sinh_vien')->firstOrFail();
        $gv = User::whereRole('giang_vien')->firstOrFail();
        $data = ['title' => 'Tin nhắn kiểm thử', 'scope' => 'Toàn trường', 'content' => 'Nội dung'];
        $this->actingAs($admin)->post('/admin/thong-bao', $data + ['status' => 'Bản nháp'])->assertSessionHasNoErrors();
        $notice = Notification::whereTitle($data['title'])->firstOrFail();
        $this->actingAs($sv)->get('/sinhvien/thong-bao')->assertDontSee($notice->title);
        $this->actingAs($admin)->post(route('admin.thongbao.publish', $notice))->assertSessionHasNoErrors();
        $this->actingAs($sv)->get('/sinhvien/thong-bao')->assertSee($notice->title);
        $this->post(route('sinhvien.thongbao.read', $notice))->assertSessionHas('success');
        $this->actingAs($gv)->get('/giang-vien/thong-bao')->assertSee($notice->title);
        $this->get('/giang-vien/thong-bao?keyword=none-xyz')->assertViewHas('selectedNotice', null)->assertDontSee($notice->title);
        $this->post(route('giangvien.thongbao.readall'))->assertSessionHas('success');
        $this->actingAs($admin)->put(route('admin.thongbao.update', $notice), $data)->assertSessionHasNoErrors();
        $this->assertSame(4, $notice->recipients()->count());
        $this->assertSame(2, $notice->recipients()->wherePivot('is_read', true)->count());
        $this->assertDatabaseHas('admin_activities', ['event' => 'admin.thongbao.publish', 'subject_id' => $notice->id]);
    }

    public function test_scheduled_student_notice_appears_only_when_due_in_vietnam(): void
    {
        $this->seed();
        $this->travelTo(Carbon::parse('2026-12-13 09:00', 'Asia/Ho_Chi_Minh'));
        $this->actingAs(User::whereRole('admin')->firstOrFail());
        $data = ['title' => 'Lịch thi mới', 'scope' => 'Sinh viên', 'content' => 'Chỉ sinh viên', 'status' => 'Đã lên lịch'];
        $this->post('/admin/thong-bao', $data + ['published_at' => '2026-12-13T08:55'])->assertSessionHasErrors('published_at');
        $this->post('/admin/thong-bao', $data + ['published_at' => '2026-12-13T09:05'])->assertSessionHas('success');
        $this->actingAs(User::whereRole('sinh_vien')->firstOrFail())->get('/sinhvien/thong-bao')->assertDontSee($data['title']);
        $this->travel(5)->minutes();
        $this->get('/sinhvien/thong-bao')->assertSee($data['title']);
        $this->actingAs(User::whereRole('giang_vien')->firstOrFail())->get('/giang-vien/thong-bao')->assertDontSee($data['title']);
    }

    public function test_audience_change_removes_old_recipients_without_resetting_other_read_receipts(): void
    {
        $this->seed();
        $admin = User::whereRole('admin')->firstOrFail();
        $student = User::whereRole('sinh_vien')->firstOrFail();
        $lecturer = User::whereRole('giang_vien')->firstOrFail();
        $data = ['title' => 'Lịch tư vấn riêng', 'scope' => 'Toàn trường', 'content' => 'Nội dung'];
        $this->actingAs($admin)->post('/admin/thong-bao', $data + ['status' => 'Đã thông báo'])->assertSessionHasNoErrors();
        $notice = Notification::whereTitle($data['title'])->firstOrFail();
        $this->actingAs($lecturer)->post(route('giangvien.thongbao.read', $notice))->assertSessionHas('success');
        $data['scope'] = 'Giảng viên';
        $this->actingAs($admin)->put(route('admin.thongbao.update', $notice), $data)->assertSessionHasNoErrors();
        $this->actingAs($student)->get('/sinhvien/thong-bao')->assertDontSee($notice->title);
        $this->assertDatabaseMissing('notification_recipients', ['notification_id' => $notice->id, 'user_id' => $student->id]);
        $this->assertDatabaseHas('notification_recipients', ['notification_id' => $notice->id, 'user_id' => $lecturer->id, 'is_read' => true]);
    }

    public function test_marking_a_notice_read_preserves_inbox_filters_for_both_roles(): void
    {
        $this->seed();
        $admin = User::whereRole('admin')->firstOrFail();
        $this->actingAs($admin)->post('/admin/thong-bao', [
            'title' => 'Thông báo học vụ', 'content' => str_repeat('Lịch học ', 30).'QA-INBOX',
            'scope' => 'Toàn trường', 'status' => 'Đã thông báo',
        ])->assertSessionHasNoErrors();
        $notice = Notification::whereTitle('Thông báo học vụ')->firstOrFail();
        $filters = ['tab' => 'unread', 'keyword' => 'QA-INBOX'];
        foreach (['sinh_vien' => 'sinhvien', 'giang_vien' => 'giangvien'] as $role => $prefix) {
            $inbox = route($prefix.'.thongbao', $filters);
            $this->actingAs(User::whereRole($role)->firstOrFail())->get($inbox)->assertOk()->assertSee($notice->title);
            $this->post(route($prefix.'.thongbao.read', $notice), $filters)->assertRedirect($inbox);
            $this->get($inbox.'&id='.$notice->id)->assertOk()->assertViewHas('selectedNotice', null)->assertDontSee($notice->title);
        }
    }
}
