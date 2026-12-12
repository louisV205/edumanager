<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Đăng nhập');
    }

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $this->seed();
        $response = $this->post('/login', [
            'login' => '22A10001',
            'password' => 'password',
        ]);

        $response->assertRedirect('/sinhvien/dashboard');
    }

    public function test_lecturer_login_redirects_to_lecturer_dashboard(): void
    {
        $this->seed();
        $response = $this->post('/login', [
            'login' => 'GV00128',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('giangvien.dashboard'));
    }

    public function test_invalid_login_fails(): void
    {
        $response = $this->post('/login', [
            'login' => 'WRONG_USER',
            'password' => 'wrong_password',
        ]);

        $response->assertSessionHasErrors('login');
    }

    public function test_forgot_password_page_is_accessible(): void
    {
        $response = $this->get('/quen-mat-khau');
        $response->assertStatus(200);
        $response->assertSee('Quên mật khẩu?');
        $response->assertSee('Gửi mã xác minh');
    }

    public function test_forgot_password_submission_redirects_to_verify_code(): void
    {
        $response = $this->post('/quen-mat-khau', [
            'email' => 'nguyen.an@student.edumanager.edu.vn',
        ]);

        $response->assertRedirect(route('password.verify'));
        $response->assertSessionHas('password_reset_email', 'nguyen.an@student.edumanager.edu.vn');
    }

    public function test_verify_code_page_and_submission_redirects_to_reset_password(): void
    {
        $page = $this->withSession(['password_reset_email' => 'demo@gmail.com'])
            ->get('/xac-minh-ma');

        $page->assertStatus(200);
        $page->assertSee('Kiểm tra email');
        $page->assertSee('d•••••@gmail.com.');

        $submit = $this->withSession([
            'password_reset_email' => 'demo@gmail.com',
            'password_reset_otp' => '123456',
            'password_reset_expires_at' => now()->addMinutes(10)->timestamp,
        ])->post('/xac-minh-ma', ['otp' => '123456']);

        $submit->assertRedirect(route('password.reset'));
    }

    public function test_reset_password_page_and_submission_redirects_to_login(): void
    {
        $page = $this->get('/tao-mat-khau-moi');
        $page->assertStatus(200);
        $page->assertSee('Tạo mật khẩu mới');
        $page->assertSee('Đổi mật khẩu');

        $submit = $this->withSession(['password_reset_email' => 'nguyen.an@student.edumanager.edu.vn'])
            ->post('/tao-mat-khau-moi', [
                'password' => 'NewPass123',
                'password_confirmation' => 'NewPass123',
            ]);

        $submit->assertRedirect(route('login'));
        $submit->assertSessionHas('status');
    }

    public function test_change_password_validates_old_password_and_format(): void
    {
        // Sai mật khẩu hiện tại
        $wrongOld = $this->from('/giang-vien/ho-so')->post('/doi-mat-khau', [
            'current_password' => 'wrong_old_pass',
            'new_password' => 'NewPass123',
            'new_password_confirmation' => 'NewPass123',
        ]);
        $wrongOld->assertRedirect('/giang-vien/ho-so');
        $wrongOld->assertSessionHasErrors('current_password');

        // Sai định dạng mật khẩu mới (thiếu số)
        $badFormat = $this->from('/sinhvien/ho-so')->post('/doi-mat-khau', [
            'current_password' => 'password',
            'new_password' => 'onlyletters',
            'new_password_confirmation' => 'onlyletters',
        ]);
        $badFormat->assertRedirect('/sinhvien/ho-so');
        $badFormat->assertSessionHasErrors('new_password');

        // Đổi mật khẩu hợp lệ
        $valid = $this->from('/admin/ho-so')->post('/doi-mat-khau', [
            'current_password' => 'password',
            'new_password' => 'SecurePass99',
            'new_password_confirmation' => 'SecurePass99',
        ]);
        $valid->assertRedirect('/admin/ho-so');
        $valid->assertSessionHas('password_success');
    }
}
