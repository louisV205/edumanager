<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Throwable;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        $user = $request->user();

        if ($user?->is_active) {
            return $this->redirectByRole($user);
        }

        if ($user) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Vui lòng nhập tên đăng nhập hoặc mã số.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        try {
            $user = User::where('username', $input['login'])
                ->orWhere('email', $input['login'])
                ->first();

            if ($user?->is_active && Hash::check($input['password'], $user->password)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();
                $request->session()->put([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_code' => $user->username,
                    'user_role' => $user->role,
                ]);

                return $this->redirectByRole($user);
            }
        } catch (Throwable $error) {
            report($error);

            return back()->withErrors(['login' => 'Chưa thể đăng nhập. Vui lòng thử lại sau.'])
                ->withInput($request->only('login'));
        }

        return back()->withErrors(['login' => 'Tên đăng nhập hoặc mật khẩu không chính xác, hoặc tài khoản đã khóa.'])
            ->withInput($request->only('login'));
    }

    protected function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.preview.dashboard'),
            'sinh_vien' => redirect('/sinhvien/dashboard'),
            default => redirect()->route('giangvien.dashboard'),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Bạn đã đăng xuất khỏi hệ thống thành công.');
    }
}
