<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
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
        $this->assertAuthenticatedAs(User::whereUsername('22A10001')->firstOrFail());
    }

    public function test_lecturer_login_redirects_to_lecturer_dashboard(): void
    {
        $this->seed();
        $response = $this->post('/login', [
            'login' => 'GV00128',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('giangvien.dashboard'));
        $this->assertAuthenticatedAs(User::whereUsername('GV00128')->firstOrFail());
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

    private function requestCode(): string
    {
        $this->seed();
        $user = User::whereUsername('22A10001')->firstOrFail();
        $this->post('/quen-mat-khau', ['email' => $user->email])->assertRedirect(route('password.verify'));
        $message = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage();
        preg_match('/[0-9]{6}/', $message->getTextBody(), $match);

        return $match[0];
    }

    public function test_reset_requires_a_verified_code_and_consumes_it(): void
    {
        $code = $this->requestCode();
        $user = User::whereUsername('22A10001')->firstOrFail();
        $this->get('/xac-minh-ma')->assertOk()->assertSee('Kiểm tra email');
        $this->post('/xac-minh-ma', ['otp' => '000000'])->assertSessionHasErrors('otp');
        $this->post('/xac-minh-ma', ['otp' => $code])->assertRedirect(route('password.reset'));
        $this->get('/tao-mat-khau-moi')->assertOk()->assertSee('Đổi mật khẩu');
        $this->post('/tao-mat-khau-moi', [
            'password' => 'NewPass123', 'password_confirmation' => 'NewPass123',
        ])->assertRedirect(route('login'))->assertSessionMissing('password_reset');
        $this->assertTrue(Hash::check('NewPass123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_unverified_or_expired_request_cannot_change_password(): void
    {
        $this->get('/tao-mat-khau-moi')->assertRedirect(route('password.request'));
        $code = $this->requestCode();
        $this->post('/xac-minh-ma', ['otp' => $code])->assertRedirect(route('password.reset'));
        $this->travel(10)->minutes();
        $this->post('/tao-mat-khau-moi', ['password' => 'NewPass123', 'password_confirmation' => 'NewPass123'])
            ->assertRedirect(route('password.request'));
        $this->assertTrue(Hash::check('password', User::whereUsername('22A10001')->firstOrFail()->password));
    }

    public function test_empty_login_and_invalid_recovery_email_point_to_each_field(): void
    {
        $this->post('/login')->assertSessionHasErrors(['login', 'password']);
        $this->post('/login', ['login' => 'ABC'])->assertSessionHasErrors('password');
        $this->post('/login', ['password' => 'Example1'])->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->post('/quen-mat-khau', ['email' => 'sai'])->assertSessionHasErrors('email');
        $this->post('/quen-mat-khau', ['email' => 'unknown@example.test'])->assertRedirect(route('password.verify'));
        $this->assertDatabaseCount('password_reset_tokens', 0);
        $this->assertCount(0, Mail::mailer()->getSymfonyTransport()->messages());
    }

    public function test_resend_countdown_survives_reload_and_preserves_original_code(): void
    {
        $this->freezeTime();
        $code = $this->requestCode();
        $this->travel(30)->seconds();
        $this->post('/xac-minh-ma/gui-lai')->assertRedirect(route('password.verify'));
        $this->get('/xac-minh-ma')->assertSee('00:15');
        $this->get('/xac-minh-ma')->assertSee('00:15');
        $this->assertCount(1, Mail::mailer()->getSymfonyTransport()->messages());
        $this->post('/xac-minh-ma', ['otp' => $code])->assertRedirect(route('password.reset'));
    }

    public function test_fifth_invalid_code_ends_recovery_without_changing_password(): void
    {
        $this->requestCode();
        $user = User::whereUsername('22A10001')->firstOrFail();
        for ($attempt = 1; $attempt < 5; $attempt++) {
            $this->post('/xac-minh-ma', ['otp' => '000000'])->assertSessionHasErrors('otp');
        }
        $this->post('/xac-minh-ma', ['otp' => '000000'])->assertRedirect(route('password.request'))
            ->assertSessionMissing('password_reset');
        $this->assertDatabaseCount('password_reset_tokens', 0);
        $this->assertSame($user->password, $user->fresh()->password);
    }

    public function test_resending_requires_a_new_verification(): void
    {
        $code = $this->requestCode();
        $this->post('/xac-minh-ma', ['otp' => $code])->assertRedirect(route('password.reset'));
        $this->post('/xac-minh-ma/gui-lai')->assertRedirect(route('password.verify'));
        $this->get('/tao-mat-khau-moi')->assertRedirect(route('password.request'));
    }

    public function test_change_password_validates_old_password_and_format(): void
    {
        $this->seed();
        $admin = User::whereRole('admin')->firstOrFail();
        $this->actingAs($admin);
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
        $valid = $this->from('/admin/tai-khoan')->post('/doi-mat-khau', [
            'current_password' => 'password',
            'new_password' => 'SecurePass99',
            'new_password_confirmation' => 'SecurePass99',
        ]);
        $valid->assertRedirect('/admin/tai-khoan');
        $valid->assertSessionHas('password_success');
        $this->assertTrue(Hash::check('SecurePass99', $admin->fresh()->password));
    }

    public function test_mail_failure_removes_the_code_and_allows_a_new_request(): void
    {
        $this->seed();
        $email = User::where('role', 'sinh_vien')->firstOrFail()->email;
        $mailer = Mail::getFacadeRoot();
        Mail::shouldReceive('raw')->once()->andThrow(new RuntimeException('Simulated SMTP failure'));
        $this->post('/quen-mat-khau', ['email' => $email])->assertRedirect(route('password.request'))
            ->assertSessionHasErrors(['email' => 'Chưa gửi được mã. Vui lòng thử lại sau.'])
            ->assertSessionMissing('password_reset');
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $email]);
        Mail::swap($mailer);
        $this->post('/quen-mat-khau', ['email' => $email])->assertRedirect(route('password.verify'));
        $mail = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage();
        preg_match('/[0-9]{6}/', $mail->getTextBody(), $match);
        $this->post('/xac-minh-ma', ['otp' => $match[0]])->assertRedirect(route('password.reset'));
    }
}
