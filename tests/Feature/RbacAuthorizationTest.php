<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RbacAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeder_populates_rbac_tables_and_gate_evaluates_permissions(): void
    {
        $admin = User::where('username', 'ADM0001')->firstOrFail();
        $lecturer = User::where('username', 'GV00128')->firstOrFail();
        $student = User::where('username', '22A10001')->firstOrFail();

        $this->assertDatabaseHas('permissions', ['code' => 'grades.edit']);
        $this->assertDatabaseHas('permissions', ['code' => 'users.manage']);
        $this->assertDatabaseHas('user_roles', ['user_id' => $lecturer->id]);

        $this->assertTrue(Gate::forUser($admin)->allows('users.manage'));
        $this->assertFalse(Gate::forUser($admin)->allows('grades.edit'));
        $this->assertTrue(Gate::forUser($lecturer)->allows('grades.edit'));
        $this->assertFalse(Gate::forUser($lecturer)->allows('users.manage'));
        $this->assertTrue(Gate::forUser($student)->allows('enrollments.manage'));
        $this->assertFalse(Gate::forUser($student)->allows('grades.edit'));
    }

    public function test_revoking_permission_in_database_blocks_access_without_code_changes(): void
    {
        $lecturer = User::where('username', 'GV00128')->firstOrFail();
        $lecturerRole = Role::where('name', 'giang_vien')->firstOrFail();
        $gradesEdit = Permission::where('code', 'grades.edit')->firstOrFail();

        $this->actingAs($lecturer)->get('/giang-vien/nhap-diem')->assertOk();

        // Thu hồi quyền grades.edit trực tiếp trong DB
        DB::table('role_permissions')
            ->where('role_id', $lecturerRole->id)
            ->where('permission_id', $gradesEdit->id)
            ->delete();

        $this->actingAs($lecturer)->get('/giang-vien/nhap-diem')->assertForbidden();
        $this->actingAs($lecturer)->post('/giang-vien/nhap-diem', ['section_code' => 'WEB302.01'])->assertForbidden();

        // Cấp lại quyền -> truy cập hoạt động bình thường
        DB::table('role_permissions')->insert([
            'role_id' => $lecturerRole->id,
            'permission_id' => $gradesEdit->id,
        ]);

        $this->actingAs($lecturer)->get('/giang-vien/nhap-diem')->assertOk();
    }

    public function test_user_with_multiple_roles_inherits_permissions_from_all_assigned_roles(): void
    {
        $lecturer = User::where('username', 'GV00128')->firstOrFail();
        $accountantRole = Role::create([
            'name' => 'ke_toan',
            'display_name' => 'Kế toán học phí',
            'description' => 'Vai trò mở rộng chỉ duyệt học phí',
        ]);
        $tuitionManage = Permission::where('code', 'tuition.manage')->firstOrFail();
        $accountantRole->permissions()->attach($tuitionManage->id);

        // Trước khi gán thêm role: Giảng viên không có quyền quản lý học phí (Least Privilege)
        $this->assertFalse($lecturer->hasPermission('tuition.manage'));

        // Gán thêm role Kế toán cho cùng tài khoản giảng viên qua bảng nhiều-nhiều user_roles
        $lecturer->roles()->attach($accountantRole->id);

        $this->assertTrue($lecturer->hasRole('ke_toan'));
        $this->assertTrue($lecturer->hasPermission('grades.edit'));
        $this->assertTrue($lecturer->hasPermission('tuition.manage'));
        $this->assertFalse($lecturer->hasPermission('users.manage'));
    }

    public function test_row_level_security_blocks_lecturer_from_other_lecturers_sections(): void
    {
        $otherLecturer = User::where('username', 'GV00131')->firstOrFail();
        $sectionOfGv128 = CourseSection::whereHas('lecturer.user', fn ($q) => $q->where('username', 'GV00128'))->firstOrFail();

        $this->actingAs($otherLecturer)
            ->get(route('giangvien.roster', $sectionOfGv128))
            ->assertNotFound();

        $this->actingAs($otherLecturer)
            ->post(route('giangvien.nhapdiem.store'), [
                'section_code' => $sectionOfGv128->section_code,
                'action' => 'draft',
                'grades' => [],
            ])
            ->assertForbidden();
    }
}
