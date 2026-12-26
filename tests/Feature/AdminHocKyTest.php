<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHocKyTest extends TestCase
{
    use RefreshDatabase;

    protected Semester $activeSemester;

    protected Semester $upcomingSemester;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'admin', 'username' => 'admin', 'is_active' => true]));

        $this->activeSemester = Semester::create([
            'semester_code' => 'HK1-2026-2027',
            'semester_name' => 'Học kỳ 1',
            'academic_year' => '2026–2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-01-18',
            'status' => 'Đang diễn ra',
            'is_active' => true,
        ]);

        $this->upcomingSemester = Semester::create([
            'semester_code' => 'HK2-2026-2027',
            'semester_name' => 'Học kỳ 2',
            'academic_year' => '2026–2027',
            'start_date' => '2027-02-01',
            'end_date' => '2027-06-30',
            'status' => 'Sắp diễn ra',
            'is_active' => false,
        ]);
    }

    public function test_an_active_semester_cannot_be_deleted_even_when_empty(): void
    {
        $this->delete('/admin/hoc-ky/'.$this->activeSemester->id)->assertSessionHasErrors('delete');
        $this->assertTrue((bool) $this->activeSemester->fresh()->is_active);
    }

    public function test_semester_index_displays_real_database_data(): void
    {
        $response = $this->get('/admin/hoc-ky');
        $response->assertStatus(200);
        $response->assertSee('HK1-2026-2027');
        $response->assertSee('HK2-2026-2027');
    }

    public function test_semester_search_and_status_filter_work(): void
    {
        $search = $this->get('/admin/hoc-ky?q=HK2-2026-2027');
        $search->assertStatus(200);
        $search->assertSee('HK2-2026-2027');
        $search->assertDontSee('HK1-2026-2027');

        $filter = $this->get('/admin/hoc-ky?status='.urlencode('Sắp diễn ra'));
        $filter->assertStatus(200);
        $filter->assertSee('HK2-2026-2027');
        $filter->assertDontSee('HK1-2026-2027');
    }

    public function test_create_update_and_delete_constraints(): void
    {
        $create = $this->post('/admin/hoc-ky', [
            'semester_code' => 'HK1-2027-2028',
            'semester_full_name' => 'Học kỳ 1 · Năm học 2027–2028',
            'start_date' => '2027-09-01',
            'end_date' => '2028-01-15',
            'status' => 'Sắp diễn ra',
        ]);
        $create->assertRedirect(route('admin.hocky'));
        $this->assertDatabaseHas('semesters', ['semester_code' => 'HK1-2027-2028']);

        $update = $this->put('/admin/hoc-ky/'.$this->upcomingSemester->id, [
            'semester_code' => 'HK2-2026-2027',
            'semester_full_name' => 'Học kỳ 2 · Năm học 2026–2027',
            'start_date' => '2027-02-01',
            'end_date' => '2027-06-30',
            'status' => 'Đã kết thúc',
        ]);
        $update->assertRedirect(route('admin.hocky'));
        $this->assertDatabaseHas('semesters', [
            'id' => $this->upcomingSemester->id,
            'status' => 'Đã kết thúc',
        ]);

        // Tạo lớp học phần gắn với activeSemester -> không cho xóa học kỳ này
        $course = Course::create(['course_code' => 'WEB302', 'course_name' => 'Lập trình Web', 'credits' => 3]);
        CourseSection::create([
            'course_id' => $course->id,
            'semester_id' => $this->activeSemester->id,
            'section_code' => 'WEB302.01',
            'capacity' => 40,
            'status' => 'Đang mở',
        ]);

        $blockedDelete = $this->delete('/admin/hoc-ky/'.$this->activeSemester->id);
        $blockedDelete->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('semesters', ['id' => $this->activeSemester->id]);

        // Học kỳ chưa có lớp -> xóa được
        $delete = $this->delete('/admin/hoc-ky/'.$this->upcomingSemester->id);
        $delete->assertRedirect(route('admin.hocky'));
        $this->assertDatabaseMissing('semesters', ['id' => $this->upcomingSemester->id]);
    }
}
