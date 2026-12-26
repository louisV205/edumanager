<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function sendResetCode(Request $request): RedirectResponse
    {
        $input = $request->validate(['email' => ['required', 'email', 'max:255']], [
            'email.*' => 'Hãy nhập địa chỉ email hợp lệ, tối đa 255 ký tự.',
        ]);

        return $this->sendCode(strtolower(trim($input['email'])));
    }

    public function resendResetCode(): RedirectResponse
    {
        $email = session('password_reset.email');

        return $email ? $this->sendCode($email) : redirect()->route('password.request');
    }

    private function sendCode(string $email): RedirectResponse
    {
        session()->forget('password_reset');
        $user = User::where('email', $email)->where('is_active', true)->first();
        $cooldown = $this->resendKey($email);
        if (Cache::add($cooldown, now()->timestamp + 45, 45) && $user) {
            $email = $user->email;
            $code = (string) random_int(100000, 999999);
            $token = Hash::make($code);
            DB::table('password_reset_tokens')->updateOrInsert(['email' => $email], [
                'token' => $token, 'created_at' => now(),
            ]);

            try {
                Mail::raw("Mã xác minh EduManager của bạn là $code. Mã dùng một lần trong 10 phút.", function ($message) use ($email) {
                    $message->to($email)->subject('Đặt lại mật khẩu EduManager');
                });
            } catch (Throwable $error) {
                Cache::forget($cooldown);
                report($error);
                DB::table('password_reset_tokens')->where('email', $email)->where('token', $token)->delete();

                return redirect()->route('password.request')->withErrors(['email' => 'Chưa gửi được mã. Vui lòng thử lại sau.']);
            }
        }

        session(['password_reset' => ['email' => $email, 'user_id' => $user?->id]]);
        $status = config('mail.default') === 'log'
            ? 'Chế độ thử nghiệm ghi mã vào nhật ký Laravel nếu tài khoản hợp lệ.'
            : 'Nếu tài khoản hợp lệ, vui lòng kiểm tra email để lấy mã xác minh.';

        return redirect()->route('password.verify')->with('status', $status);
    }

    private function resendKey(string $email): string
    {
        return 'reset-resend:'.hash('sha256', strtolower($email));
    }

    public function showVerifyCodeForm(): View|RedirectResponse
    {
        $email = session('password_reset.email');
        if (! $email) {
            return redirect()->route('password.request');
        }

        $maskedEmail = mb_substr($email, 0, 1).'•••••'.strstr($email, '@');

        $remaining = max(0, (int) Cache::get($this->resendKey($email)) - now()->timestamp);

        return view('auth.verify-code', compact('maskedEmail', 'remaining'));
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate(['otp' => ['required', 'digits:6']], ['otp.*' => 'Nhập đủ 6 chữ số.']);
        $token = $this->currentToken();
        if (! $token) {
            return $this->expired();
        }
        if (! Hash::check($request->input('otp'), $token)) {
            if (RateLimiter::hit('reset-code:'.hash('sha256', $token), 600) >= 5) {
                $email = session('password_reset.email');
                if (DB::table('password_reset_tokens')->where('email', $email)->where('token', $token)->delete()) {
                    Cache::forget($this->resendKey($email));
                }

                return $this->expired();
            }

            return back()->withErrors(['otp' => 'Mã xác minh không đúng hoặc đã hết hạn.']);
        }

        $request->session()->regenerate();
        session(['password_reset.verified' => hash('sha256', $token)]);

        return redirect()->route('password.reset');
    }

    private function currentToken(): ?string
    {
        return DB::table('password_reset_tokens')
            ->where('email', session('password_reset.email'))
            ->where('created_at', '>', now()->subMinutes(10))
            ->value('token');
    }

    private function verifiedToken(): ?string
    {
        $token = $this->currentToken();
        if (! $token || ! hash_equals(hash('sha256', $token), (string) session('password_reset.verified'))) {
            return null;
        }

        return $token;
    }

    public function showResetPasswordForm(): View|RedirectResponse
    {
        return $this->verifiedToken() ? view('auth.reset-password') : $this->expired();
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $token = $this->verifiedToken();
        if (! $token) {
            return $this->expired();
        }
        $data = $request->validate(['password' => [...User::passwordRules(), 'confirmed']], [
            'password.confirmed' => 'Xác nhận mật khẩu chưa khớp.',
            'password.*' => 'Mật khẩu cần ít nhất 8 ký tự, có chữ và số, tối đa 72 byte.',
        ]);

        $saved = DB::transaction(function () use ($token, $data) {
            $user = User::whereKey(session('password_reset.user_id'))->where('email', session('password_reset.email'))
                ->where('is_active', true)->lockForUpdate()->first();
            if (! $user) {
                return false;
            }
            // Chỉ phiên xác minh đúng mã mới nhất được dùng mã đó một lần.
            $consumed = DB::table('password_reset_tokens')->where('email', $user->email)
                ->where('token', $token)->where('created_at', '>', now()->subMinutes(10))->delete();
            if (! $consumed) {
                return false;
            }
            $user->replacePassword($data['password']);

            return true;
        });

        if (! $saved) {
            return $this->expired();
        }
        Cache::forget($this->resendKey(session('password_reset.email')));
        $request->session()->forget('password_reset');

        return redirect()->route('login')->with('status', 'Đã đổi mật khẩu. Vui lòng đăng nhập lại.');
    }

    private function expired(): RedirectResponse
    {
        session()->forget('password_reset');

        return redirect()->route('password.request')->withErrors(['email' => 'Bạn cần xác minh lại email.']);
    }
}
