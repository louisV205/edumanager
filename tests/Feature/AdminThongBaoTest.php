<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminThongBaoTest extends TestCase
{
    use RefreshDatabase;

    protected Notification $lecturerNotice;

    protected Notification $draftNotice;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'admin', 'username' => 'admin', 'is_active' => true]));

        $this->lecturerNotice = Notification::create([
            'title' => 'Lịch khóa điểm giữa kỳ',
            'content' => 'Giảng viên hoàn tất điểm thành phần.',
            'scope' => 'Giảng viên',
            'status' => 'Đã thông báo',
            'published_at' => now(),
        ]);

        Notification::create([
            'title' => 'Nhắc sinh viên hoàn tất học phí',
            'content' => 'Sinh viên kiểm tra công nợ.',
            'scope' => 'Sinh viên',
            'status' => 'Đã thông báo',
            'published_at' => now(),
        ]);

        $this->draftNotice = Notification::create([
            'title' => 'Thông báo lịch nghỉ lễ',
            'content' => 'Bản nháp lịch nghỉ lễ.',
            'scope' => 'Toàn trường',
            'status' => 'Bản nháp',
            'published_at' => null,
        ]);
    }

    public function test_notification_index_displays_real_database_data(): void
    {
        $response = $this->get('/admin/thong-bao');
        $response->assertStatus(200);
        $response->assertSee('Lịch khóa điểm giữa kỳ');
        $response->assertSee('Thông báo lịch nghỉ lễ');
        $response->assertSee('Phát hành');
    }

    public function test_notification_scope_and_status_filtering(): void
    {
        $byLecturer = $this->get('/admin/thong-bao?scope='.urlencode('Giảng viên'));
        $byLecturer->assertStatus(200);
        $byLecturer->assertSee('Lịch khóa điểm giữa kỳ');
        $byLecturer->assertDontSee('Nhắc sinh viên hoàn tất học phí');

        $byDraft = $this->get('/admin/thong-bao?status='.urlencode('Bản nháp'));
        $byDraft->assertStatus(200);
        $byDraft->assertSee('Thông báo lịch nghỉ lễ');
        $byDraft->assertSee('Tổng: <strong>1 thông báo</strong>', false);
    }

    public function test_notification_crud_publish_and_schedule_operations(): void
    {
        $create = $this->post('/admin/thong-bao', [
            'title' => 'Thông báo lịch thi cuối kỳ',
            'content' => 'Xem lịch thi trên cổng thông tin.',
            'scope' => 'Toàn trường',
            'status' => 'Bản nháp',
        ]);
        $create->assertRedirect(route('admin.thongbao'));
        $this->assertDatabaseHas('notifications', [
            'title' => 'Thông báo lịch thi cuối kỳ',
            'status' => 'Bản nháp',
        ]);

        // Phát hành bản nháp
        $publish = $this->post('/admin/thong-bao/'.$this->draftNotice->id.'/phat-hanh');
        $publish->assertRedirect(route('admin.thongbao'));
        $this->assertDatabaseHas('notifications', [
            'id' => $this->draftNotice->id,
            'status' => 'Đã thông báo',
        ]);

        // Lên lịch phát hành
        $schedule = $this->post('/admin/thong-bao/'.$this->lecturerNotice->id.'/len-lich', [
            'published_at' => now('Asia/Ho_Chi_Minh')->addDay()->format('Y-m-d\TH:i'),
        ]);
        $schedule->assertRedirect(route('admin.thongbao'));
        $this->assertDatabaseHas('notifications', [
            'id' => $this->lecturerNotice->id,
            'status' => 'Đã lên lịch',
        ]);

        // Chỉnh sửa
        $update = $this->put('/admin/thong-bao/'.$this->lecturerNotice->id, [
            'title' => 'Lịch khóa điểm giữa kỳ (Mới)',
            'content' => 'Nội dung cập nhật.',
            'scope' => 'Giảng viên',
        ]);
        $update->assertRedirect(route('admin.thongbao'));
        $this->assertDatabaseHas('notifications', [
            'id' => $this->lecturerNotice->id,
            'title' => 'Lịch khóa điểm giữa kỳ (Mới)',
        ]);

        // Xóa
        $delete = $this->delete('/admin/thong-bao/'.$this->draftNotice->id);
        $delete->assertRedirect(route('admin.thongbao'));
        $this->assertDatabaseMissing('notifications', ['id' => $this->draftNotice->id]);
    }
}
