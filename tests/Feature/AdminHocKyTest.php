<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminHocKyTest extends TestCase
{
    public function test_semester_index_displays_data(): void
    {
        $response = $this->get('/admin/hoc-ky');
        $response->assertStatus(200);
        $response->assertSee('Học kỳ');
        $response->assertSee('HK1-2026-2027');
        $response->assertSee('Đang diễn ra');
        $response->assertSee('Sắp diễn ra');
        $response->assertSee('Đã kết thúc');
    }

    public function test_semester_search_and_status_filter_work(): void
    {
        $search = $this->get('/admin/hoc-ky?q=HK2-2026-2027');
        $search->assertStatus(200);
        $search->assertSee('HK2-2026-2027');
        $search->assertDontSee('HK1-2026-2027');

        $filter = $this->get('/admin/hoc-ky?status=' . urlencode('Sắp diễn ra'));
        $filter->assertStatus(200);
        $filter->assertSee('HK2-2026-2027');
        $filter->assertDontSee('HK1-2026-2027');
    }

    public function test_create_update_delete_semester_crud(): void
    {
        // Create
        $create = $this->post('/admin/hoc-ky', [
            'semester_code' => 'HK1-2027-2028',
            'semester_full_name' => 'Học kỳ 1 · Năm học 2027–2028',
            'start_date' => '2027-09-01',
            'end_date' => '2028-01-15',
            'status' => 'Sắp diễn ra',
        ]);
        $create->assertRedirect(route('admin.hocky'));
        $create->assertSessionHas('success');

        // Update
        $update = $this->put('/admin/hoc-ky/1', [
            'semester_code' => 'HK1-2026-2027',
            'semester_full_name' => 'Học kỳ 1 · Năm học 2026–2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-01-18',
            'status' => 'Đã kết thúc',
        ]);
        $update->assertRedirect(route('admin.hocky'));
        $update->assertSessionHas('success');

        // Delete
        $delete = $this->delete('/admin/hoc-ky/12');
        $delete->assertRedirect(route('admin.hocky'));
        $delete->assertSessionHas('success');
    }
}
