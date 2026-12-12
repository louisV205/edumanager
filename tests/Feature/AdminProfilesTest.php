<?php

namespace Tests\Feature;

use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProfilesTest extends TestCase
{
    use RefreshDatabase;

    private const API = '/api/admin/ho-so';

    public function test_profile_api_requires_an_active_admin(): void
    {
        $this->seed();
        $this->getJson(self::API)->assertUnauthorized();
        $this->actingAs(User::where('role', 'giang_vien')->firstOrFail());
        $this->getJson(self::API)->assertForbidden();
        $this->postJson(self::API.'/sinh-vien', [])->assertForbidden();
    }

    public function test_lists_and_reads_both_existing_profile_types_with_linked_contact_data(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $student = Student::firstOrFail();
        $lecturer = Lecturer::firstOrFail();

        $this->getJson(self::API)->assertOk()->assertJsonPath('meta.total', 4);
        $this->getJson(self::API.'?loai=sinh-vien&status='.rawurlencode('Đang học'))
            ->assertOk()->assertJsonPath('meta.total', 2)->assertJsonPath('data.0.role', 'Sinh viên');
        $this->getJson(self::API.'?q='.rawurlencode($lecturer->user->email))
            ->assertOk()->assertJsonPath('data.0.code', $lecturer->lecturer_code);
        $this->getJson(self::API.'/sinh-vien/'.$student->id)->assertOk()
            ->assertJsonPath('data.email', $student->user->email)->assertJsonPath('data.cohort', $student->academic_year)
            ->assertJsonMissingPath('data.password');
        $this->getJson(self::API.'/giang-vien/'.$lecturer->id)->assertOk()
            ->assertJsonPath('data.department', $lecturer->department)->assertJsonPath('data.division', $lecturer->specialization);
    }

    public function test_admin_can_create_update_and_delete_a_student_profile_without_removing_the_account(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $student = $this->account('sv-hoso', 'sinh_vien');
        $lecturer = $this->account('gv-hoso', 'giang_vien');

        $this->getJson(self::API.'/tai-khoan?loai=sinh-vien&q=hoso')->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $student->id);
        $input = [
            'user_id' => $student->id, 'code' => 'SV-HOSO', 'name' => 'Sinh viên mới', 'status' => 'Đang học',
            'class_name' => '24A', 'major' => 'Công nghệ thông tin', 'cohort' => '2024–2028',
            'email' => $student->email, 'phone' => '0901 234 567',
        ];
        $this->postJson(self::API.'/sinh-vien', array_replace($input, ['user_id' => $lecturer->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('user_id');
        $id = $this->postJson(self::API.'/sinh-vien', $input)->assertCreated()->assertJsonPath('data.user_id', $student->id)->json('data.id');
        $this->postJson(self::API.'/sinh-vien', $input)->assertUnprocessable()->assertJsonValidationErrors('user_id');
        $this->getJson(self::API.'/tai-khoan?loai=sinh-vien&q=hoso')->assertOk()->assertJsonCount(0, 'data');

        $url = self::API.'/sinh-vien/'.$id;
        $this->patchJson($url, $input)->assertUnprocessable()->assertJsonValidationErrors('user_id');
        unset($input['user_id']);
        $this->patchJson($url, array_replace($input, ['email' => $lecturer->email]))
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->patchJson($url, array_replace($input, ['email' => 'sv-moi@example.test', 'status' => 'Bảo lưu']))
            ->assertOk()->assertJsonPath('data.status', 'Bảo lưu')->assertJsonPath('data.phone', '0901 234 567');
        $this->assertSame('sv-moi@example.test', $student->fresh()->email);
        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertNotFound();
        $this->assertDatabaseHas('users', ['id' => $student->id]);
    }

    public function test_admin_can_manage_new_lecturer_profiles_and_cannot_delete_academic_history(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $account = $this->account('gv-hoso', 'giang_vien');
        $lecturer = Lecturer::has('sections')->firstOrFail();
        $student = Student::has('enrollments')->firstOrFail();

        $this->deleteJson(self::API.'/sinh-vien/'.$student->id)->assertUnprocessable()->assertJsonValidationErrors('profile');
        $this->deleteJson(self::API.'/giang-vien/'.$lecturer->id)->assertUnprocessable()->assertJsonValidationErrors('profile');

        $input = [
            'user_id' => $account->id, 'code' => 'GV-HOSO', 'name' => 'Giảng viên mới', 'status' => 'Đang công tác',
            'department' => 'Khoa Toán', 'division' => 'Toán ứng dụng', 'position' => 'Giảng viên',
            'email' => $account->email, 'phone' => null,
        ];
        $id = $this->postJson(self::API.'/giang-vien', $input)->assertCreated()
            ->assertJsonPath('data.division', 'Toán ứng dụng')->json('data.id');
        unset($input['user_id']);
        $url = self::API.'/giang-vien/'.$id;
        $this->patchJson($url, array_replace($input, ['status' => 'Đang học']))
            ->assertUnprocessable()->assertJsonValidationErrors('status');
        $this->patchJson($url, array_replace($input, ['position' => 'Trưởng bộ môn', 'status' => 'Nghỉ phép']))
            ->assertOk()->assertJsonPath('data.position', 'Trưởng bộ môn');
        $this->getJson($url)->assertOk()->assertJsonPath('data.status', 'Nghỉ phép');
        $this->deleteJson($url)->assertOk();
        $this->assertDatabaseMissing('lecturers', ['id' => $id]);
        $this->assertDatabaseHas('users', ['id' => $account->id]);
    }

    private function account(string $username, string $role): User
    {
        return User::create([
            'username' => $username, 'name' => $username, 'role' => $role,
            'email' => $username.'@example.test', 'password' => 'Valid12345',
        ]);
    }
}
