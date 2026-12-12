<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private const API = '/api/admin/nguoi-dung';

    public function test_routes_require_an_active_admin_with_a_real_session(): void
    {
        $this->seed();
        $this->withSession(['user_role' => 'admin'])->getJson(self::API)->assertUnauthorized();
        $this->get('/admin/nguoi-dung')->assertRedirect(route('login'));
        foreach (['sinh_vien', 'giang_vien'] as $role) {
            $this->actingAs(User::where('role', $role)->firstOrFail());
            $this->getJson(self::API.'/99999')->assertForbidden();
            $this->postJson(self::API, $this->account())->assertForbidden();
            $this->get('/admin/nguoi-dung')->assertForbidden();
        }
        $admin = User::where('role', 'admin')->firstOrFail();
        $admin->update(['is_active' => false]);
        $this->actingAs($admin)->getJson(self::API)->assertForbidden();
    }

    public function test_admin_login_uses_the_stored_password_and_respects_lock(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $admin->update(['password' => 'AdminReal789']);
        foreach (['password', '123456', 'Password@123'] as $wrongPassword) {
            $this->post('/login', ['login' => $admin->username, 'password' => $wrongPassword])
                ->assertSessionHasErrors('login');
            $this->assertGuest();
        }
        $this->post('/login', ['login' => $admin->username, 'password' => 'AdminReal789'])
            ->assertRedirect('/admin');
        $this->get('/admin/nguoi-dung')->assertOk()->assertSee('Thêm tài khoản mới');
        $this->post('/logout')->assertRedirect(route('login'));
        $admin->update(['is_active' => false]);
        $this->post('/login', ['login' => $admin->username, 'password' => 'AdminReal789'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_admin_can_create_find_edit_lock_reset_and_delete_a_user(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $input = $this->account();
        $response = $this->postJson(self::API, $input)->assertCreated()->assertJsonMissingPath('data.password');
        $id = $response->json('data.id');
        $url = self::API.'/'.$id;
        $this->assertTrue(Hash::check($input['password'], User::findOrFail($id)->password));
        $this->postJson(self::API, $input)->assertUnprocessable()->assertJsonValidationErrors(['username', 'email']);
        $this->getJson(self::API.'?q=TestMoi&role=sinh_vien&is_active=1')
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->getJson($url)->assertOk()->assertJsonPath('data.unit', 'Lớp 24A')->assertJsonMissingPath('data.remember_token');

        unset($input['password']);
        $this->patchJson($url, array_replace($input, ['name' => 'Họ tên mới', 'role' => 'giang_vien']))->assertOk()
            ->assertJsonPath('data.role', 'giang_vien');
        $this->assertSame('giang_vien', User::findOrFail($id)->roleModel->name);
        $this->assertTrue(Hash::check('DemoUser789', User::findOrFail($id)->password));

        $this->patchJson($url.'/trang-thai', ['is_active' => false])->assertOk()->assertJsonPath('data.is_active', false);
        $this->patchJson($url.'/mat-khau', ['password' => 'TooShort'])->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->patchJson($url.'/mat-khau', ['password' => str_repeat('é', 40).'A9'])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->patchJson($url.'/mat-khau', ['password' => 'NewSecret456'])->assertOk();
        $this->assertTrue(Hash::check('NewSecret456', User::findOrFail($id)->password));
        $this->patchJson($url.'/trang-thai', ['is_active' => true])->assertOk()->assertJsonPath('data.is_active', true);

        $this->deleteJson($url)->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $id]);
        $this->getJson($url)->assertNotFound();
    }

    public function test_admin_cannot_remove_own_access_or_delete_a_linked_account(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);
        $ownUrl = self::API.'/'.$admin->id;
        $this->patchJson($ownUrl.'/trang-thai', ['is_active' => false])->assertUnprocessable();
        $this->patchJson($ownUrl, array_replace($this->account(), [
            'username' => $admin->username,
            'email' => $admin->email,
        ]))->assertUnprocessable()->assertJsonValidationErrors('role');
        $this->deleteJson($ownUrl)->assertUnprocessable();
        $student = User::where('role', 'sinh_vien')->has('student')->firstOrFail();
        $this->deleteJson(self::API.'/'.$student->id)->assertUnprocessable();
        $this->patchJson(self::API.'/'.$student->id, array_replace($this->account(), [
            'username' => $student->username,
            'email' => $student->email,
            'role' => 'giang_vien',
        ]))->assertUnprocessable()->assertJsonValidationErrors('role');
        $this->assertNotNull($student->fresh()->student);
        $this->assertTrue($admin->fresh()->isAdmin());
    }

    private function account(): array
    {
        return [
            'username' => 'TestMoi', 'name' => 'Tài khoản mới', 'email' => 'test-api@example.test',
            'role' => 'sinh_vien', 'is_active' => true, 'unit' => 'Lớp 24A', 'password' => 'DemoUser789',
        ];
    }
}
