<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminThongBaoTest extends TestCase
{
    public function test_notification_index_displays_popups_and_draft_publish_action(): void
    {
        $response = $this->get('/admin/thong-bao');
        $response->assertStatus(200);
        $response->assertSee('Lọc theo phạm vi');
        $response->assertSee('Lọc theo trạng thái');
        $response->assertSee('Thao tác thông báo');
        $response->assertSee('Lên lịch phát hành');
        $response->assertSee('Lưu bản nháp');
        $response->assertSee('Phát hành');
    }

    public function test_notification_scope_and_status_filtering(): void
    {
        $byLecturer = $this->get('/admin/thong-bao?scope=' . urlencode('Giảng viên'));
        $byLecturer->assertStatus(200);
        $byLecturer->assertSee('Lịch khóa điểm giữa kỳ');
        $byLecturer->assertDontSee('Nhắc sinh viên hoàn tất học phí');

        $byAll = $this->get('/admin/thong-bao?scope=' . urlencode('Toàn trường'));
        $byAll->assertStatus(200);
        $byAll->assertSee('Điều chỉnh phòng học một số lớp');

        $byScheduled = $this->get('/admin/thong-bao?status=' . urlencode('Đã lên lịch'));
        $byScheduled->assertStatus(200);
        $byScheduled->assertSee('Kế hoạch đăng ký học phần học kỳ 2');
        $byScheduled->assertDontSee('Dự thảo quy chế đánh giá điểm rèn luyện');
    }

    public function test_notification_crud_publish_and_schedule_operations(): void
    {
        // 1. Tạo thông báo ở chế độ Bản nháp
        $create = $this->post('/admin/thong-bao', [
            'title' => 'Dự thảo lịch nghỉ Tết',
            'content' => 'Nội dung bản nháp.',
            'scope' => 'Toàn trường',
            'status' => 'Bản nháp',
        ]);
        $create->assertRedirect(route('admin.thongbao'));
        $create->assertSessionHas('success');

        // 2. Phát hành ngay bản nháp (nút Phát hành cạnh dấu 3 chấm)
        $publish = $this->post('/admin/thong-bao/8/phat-hanh');
        $publish->assertRedirect(route('admin.thongbao'));
        $publish->assertSessionHas('success');

        // 3. Lên lịch phát hành thông báo
        $schedule = $this->post('/admin/thong-bao/1/len-lich', [
            'published_at' => '2026-12-25T08:00',
        ]);
        $schedule->assertRedirect(route('admin.thongbao'));
        $schedule->assertSessionHas('success');

        // 4. Chỉnh sửa thông báo (Tiêu đề, Phạm vi, Nội dung cập nhật)
        $update = $this->put('/admin/thong-bao/1', [
            'title' => 'Lịch khóa điểm giữa kỳ (Cập nhật)',
            'content' => 'Nội dung đã cập nhật.',
            'scope' => 'Giảng viên',
        ]);
        $update->assertRedirect(route('admin.thongbao'));
        $update->assertSessionHas('success');

        // 5. Xóa thông báo
        $delete = $this->delete('/admin/thong-bao/9');
        $delete->assertRedirect(route('admin.thongbao'));
        $delete->assertSessionHas('success');
    }
}
