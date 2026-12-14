<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if ($request->user()?->is_active) {
            return $this->dashboard($request->user());
        }

        if ($request->user()) {
            return $this->logout($request);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $input = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Vui lòng nhập tên đăng nhập hoặc email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $field = str_contains($input['login'], '@') ? 'email' : 'username';
        $user = User::where($field, trim($input['login']))->first();

        if (! $user?->is_active || ! Hash::check($input['password'], $user->password)) {
            return back()->withErrors(['login' => 'Sai thông tin đăng nhập hoặc tài khoản đã khóa.'])
                ->withInput($request->only('login'));
        }

        if (! $user->isAdmin() && ! ($user->isStudent() && $user->student) && ! ($user->isLecturer() && $user->lecturer)) {
            return back()->withErrors(['login' => 'Tài khoản chưa được liên kết hồ sơ. Vui lòng liên hệ phòng đào tạo.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget(['password_reset', 'gv_semester_id']);

        return $this->dashboard($user);
    }

    private function dashboard(User $user): RedirectResponse
    {
        return redirect()->route(match ($user->role) {
            'admin' => 'admin.preview.dashboard',
            'sinh_vien' => 'sinhvien.dashboard',
            'giang_vien' => 'giangvien.dashboard',
            default => abort(403),
        });
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);

        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'new_password' => [...User::passwordRules(), 'different:current_password', 'confirmed'],
        ], [
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'new_password.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
            'new_password.confirmed' => 'Xác nhận mật khẩu chưa khớp.',
            'new_password.*' => 'Mật khẩu cần ít nhất 8 ký tự, có chữ và số, tối đa 72 byte.',
        ]);

        DB::transaction(fn () => $user->replacePassword($data['new_password'], $request->session()->getId()));
        $request->session()->regenerate();

        return back()->with('password_success', 'Đã đổi mật khẩu.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Bạn đã đăng xuất.');
    }
}
