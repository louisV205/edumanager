<?php

namespace App\Http\Controllers\SinhVien;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PDOException;

class HoSoController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $student = $user->student;

        return view('sinhvien.ho-so', compact('user', 'student'));
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => [...User::phoneRules(), 'regex:/^(?:[^0-9]*[0-9]){8}/'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được tài khoản khác sử dụng.',
            'phone.regex' => 'Số điện thoại cần ít nhất 8 chữ số và không chứa chữ cái.',
            'phone.max' => 'Số điện thoại tối đa 20 ký tự.',
            'address.max' => 'Địa chỉ tối đa 255 ký tự.',
            'email.max' => 'Email tối đa 255 ký tự.',
        ], ['email' => 'email', 'phone' => 'số điện thoại', 'address' => 'địa chỉ']);

        try {
            $user->fill($data);
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
            $user->save();
        } catch (PDOException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Không thể lưu thông tin liên hệ. Vui lòng thử lại.');
        }

        return redirect()->route('sinhvien.hoso')->with('success', 'Đã lưu thông tin liên hệ.');
    }
}
