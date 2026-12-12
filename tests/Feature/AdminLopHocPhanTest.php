<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminLopHocPhanTest extends TestCase
{
    public function test_section_index_displays_data(): void
    {
        $response = $this->get('/admin/lop-hoc-phan');
        $response->assertStatus(200);
        $response->assertSee('Lớp học phần');
        $response->assertSee('WEB302.01');
        $response->assertSee('Tạo lớp học phần');
        $response->assertSee('Phân công giảng viên và lịch');
    }

    public function test_section_search_and_filters_work(): void
    {
        $search = $this->get('/admin/lop-hoc-phan?q=DBI202.03');
        $search->assertStatus(200);
        $search->assertSee('DBI202.03');
        $search->assertSee('Tổng: <strong>1 lớp</strong>', false);

        $status = $this->get('/admin/lop-hoc-phan?status=' . urlencode('Sắp mở'));
        $status->assertStatus(200);
        $status->assertSee('SYS301.01');
        $status->assertSee('Tổng: <strong>1 lớp</strong>', false);
    }

    public function test_create_update_assign_delete_section_crud(): void
    {
        // Create
        $create = $this->post('/admin/lop-hoc-phan', [
            'section_code' => 'WEB302.09',
            'course_code' => 'WEB302',
            'semester_label' => 'HK1 · 2026–2027',
            'lecturer_name' => 'Nguyễn Hoàng Long',
            'schedule_text' => 'Thứ 7 · Tiết 7–9',
            'room' => 'Phòng B3-501',
            'capacity' => 40,
            'status' => 'Đang mở',
        ]);
        $create->assertRedirect(route('admin.lophocphan'));
        $create->assertSessionHas('success');

        // Update
        $update = $this->put('/admin/lop-hoc-phan/1', [
            'lecturer_name' => 'Nguyễn Minh Anh',
            'schedule_text' => 'Thứ 2 · Tiết 1–2',
            'room' => 'Phòng B2-402',
            'capacity' => 45,
            'status' => 'Đang mở',
        ]);
        $update->assertRedirect(route('admin.lophocphan'));
        $update->assertSessionHas('success');

        // Assign lecturer & schedule
        $assign = $this->post('/admin/lop-hoc-phan/9/phan-cong', [
            'lecturer_name' => 'Nguyễn Hoàng Long',
            'schedule_text' => 'Thứ 7 · Tiết 7–9',
            'room' => 'Phòng B3-501',
        ]);
        $assign->assertRedirect(route('admin.lophocphan'));
        $assign->assertSessionHas('success');

        // Delete
        $delete = $this->delete('/admin/lop-hoc-phan/10');
        $delete->assertRedirect(route('admin.lophocphan'));
        $delete->assertSessionHas('success');
    }
}
